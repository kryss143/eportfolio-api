<?php

namespace App\Console\Commands;

use App\Support\MongoProbe;
use Database\Seeders\ContentSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use MongoDB\Collection;
use MongoDB\Database;
use Throwable;

/**
 * Deploy-time MongoDB bootstrap.
 *
 * Empty database: apply migrations and run the full seeders (content + admin).
 *
 * Populated database: apply pending migrations, then seed only the content
 * collections that are still empty. ContentSeeder truncates every collection
 * it seeds, so the full seeder must never run against live content an admin
 * may have edited — but skipping the whole bootstrap also meant a newly added
 * collection (e.g. work_histories) never received its migration or data on an
 * existing deployment. Backfilling empty collections fixes that: populated
 * collections are left untouched, while a collection that a new migration
 * introduced is filled from mock-data.json.
 */
class InitDatabaseCommand extends Command
{
    protected $signature = 'db:init';

    protected $description = 'Migrate and seed MongoDB only when it contains no data (safe to run on every deploy)';

    /**
     * Collections that record schema/seed bookkeeping rather than user data.
     * A leftover `migrations` ledger must not stop seeding of an otherwise
     * empty database (e.g. when an earlier seed failed after migrating).
     *
     * @var array<int, string>
     */
    private const BOOKKEEPING_COLLECTIONS = ['migrations'];

    public function handle(): int
    {
        if (! MongoProbe::available()) {
            // Do not fail the deploy: the app serves mock-data.json while
            // Mongo is down, and the next boot retries the bootstrap.
            $this->warn('db:init skipped: MongoDB is unreachable. Migrations and seeding were not run; the API will serve fallback data.');

            return self::SUCCESS;
        }

        try {
            $collectionsWithData = $this->collectionsWithData(
                DB::connection('mongodb')->getDatabase()
            );
        } catch (Throwable $e) {
            $this->warn('db:init skipped: could not inspect MongoDB: '.$e->getMessage());

            return self::SUCCESS;
        }

        if ($collectionsWithData !== []) {
            return $this->upgradePopulatedDatabase($collectionsWithData);
        }

        $this->info('db:init: database is empty, running migrations...');

        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            $this->error('db:init failed: migrations did not complete. The API will serve fallback data until this is fixed.');

            return self::FAILURE;
        }

        $this->info('db:init: running seeders...');

        if ($this->call('db:seed', ['--force' => true]) !== self::SUCCESS) {
            $this->error('db:init failed: seeders did not complete. The API will serve fallback data until this is fixed.');

            return self::FAILURE;
        }

        $this->info('db:init complete.');

        return self::SUCCESS;
    }

    /**
     * Bring a database that already holds content up to date without touching
     * it: pending migrations run (they create newly introduced collections),
     * then only collections with no documents are seeded from mock-data.json.
     *
     * @param  array<int, string>  $collectionsWithData
     */
    private function upgradePopulatedDatabase(array $collectionsWithData): int
    {
        $this->info(
            'db:init: database already contains data in ['
            .implode(', ', $collectionsWithData)
            .']; applying pending migrations...'
        );

        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            $this->error('db:init failed: migrations did not complete on the existing database.');

            return self::FAILURE;
        }

        $seeder = new ContentSeeder();
        $seeder->setCommand($this);

        try {
            $seeded = $seeder->seedMissing();
        } catch (Throwable $e) {
            $this->error('db:init failed: could not seed empty content collections: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($seeded === []) {
            $this->info('db:init: no empty content collections to seed; existing content is untouched.');
        } else {
            $this->info('db:init: seeded empty content collections ['.implode(', ', $seeded).'] from mock-data.json.');
        }

        $this->info('db:init complete.');

        return self::SUCCESS;
    }

    /**
     * Names of non-bookkeeping collections that hold at least one document.
     *
     * `findOne` is used instead of a count: on a large database it costs one
     * index/metadata probe per collection instead of a full scan, and all we
     * need to know is whether the database is untouched.
     *
     * @return array<int, string>
     */
    private function collectionsWithData(Database $database): array
    {
        $names = [];

        foreach ($database->listCollections() as $info) {
            $name = $info->getName();

            if (str_starts_with($name, 'system.') || in_array($name, self::BOOKKEEPING_COLLECTIONS, true)) {
                continue;
            }

            /** @var Collection $collection */
            $collection = $database->selectCollection($name);

            if ($collection->findOne([], ['projection' => ['_id' => 1]]) !== null) {
                $names[] = $name;
            }
        }

        return $names;
    }
}

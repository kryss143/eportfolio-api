<?php

namespace App\Console\Commands;

use App\Support\MongoProbe;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use MongoDB\Collection;
use MongoDB\Database;
use Throwable;

/**
 * Deploy-time MongoDB bootstrap: create the collections (migrations) and seed
 * the portfolio content + admin account, but only while the database holds no
 * data.
 *
 * Why a guard instead of just `migrate --seed` in the entrypoint: ContentSeeder
 * truncates every content collection before seeding. Running it on a live
 * database would wipe content an admin had edited in the panel. The container
 * therefore checks for existing documents first and leaves a non-empty
 * database completely untouched (migrations included), which is also what
 * makes container restarts and redeploys safe.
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
            $this->info(
                'db:init skipped: database already contains data in ['
                .implode(', ', $collectionsWithData)
                .']. Migrations and seeding were not run, so existing content is left untouched.'
            );
            $this->line('  Need a migration on an existing database? Run `php artisan migrate --force` explicitly.');

            return self::SUCCESS;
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

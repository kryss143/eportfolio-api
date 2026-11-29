<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Support\MongoProbe;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\CleansMongoCollections;
use Tests\TestCase;

/**
 * The deploy-time `db:init` bootstrap (docker/init-db.sh) must never touch a
 * database that already holds content — ContentSeeder truncates every
 * collection it seeds, so a guard bug here would wipe admin-edited content on
 * a redeploy.
 */
class InitDatabaseCommandTest extends TestCase
{
    use CleansMongoCollections;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cleanMongoCollections();
    }

    public function test_it_skips_migrations_and_seeding_when_any_collection_has_data(): void
    {
        DB::connection('mongodb')->getCollection('projects')->insertOne(['title' => 'Edited in the admin panel']);

        $this->artisan('db:init')
            ->expectsOutputToContain('already contains data')
            ->assertSuccessful();

        // The seeders must not have run: the document survives untouched.
        $this->assertSame(1, DB::connection('mongodb')->getCollection('projects')->countDocuments());
        $this->assertSame(
            'Edited in the admin panel',
            DB::connection('mongodb')->getCollection('projects')->findOne()['title']
        );
    }

    public function test_it_skips_when_mongodb_is_unreachable(): void
    {
        $this->pinMongoDown();

        $this->artisan('db:init')
            ->expectsOutputToContain('MongoDB is unreachable')
            ->assertSuccessful();
    }

    public function test_it_migrates_and_seeds_an_empty_database_then_skips_on_the_next_run(): void
    {
        // Use a throwaway database so this test never touches the collections
        // the rest of the suite shares. TestCase's guard is a setUp-time
        // check, so switching the config here is safe.
        $original = (string) config('database.connections.mongodb.database');
        $scratch = $original.'_db_init';

        config()->set('database.connections.mongodb.database', $scratch);
        DB::purge('mongodb');
        MongoProbe::flush();

        try {
            $this->artisan('db:init')->assertSuccessful();

            $db = DB::connection('mongodb')->getDatabase();

            $this->assertGreaterThan(0, $db->selectCollection('migrations')->countDocuments());
            $this->assertGreaterThan(0, $db->selectCollection('projects')->countDocuments());
            $this->assertSame(Project::count(), $db->selectCollection('projects')->countDocuments());

            $projects = $db->selectCollection('projects')->countDocuments();

            // Second boot on a populated database: no migrate, no seed.
            $this->artisan('db:init')
                ->expectsOutputToContain('already contains data')
                ->assertSuccessful();

            $this->assertSame($projects, $db->selectCollection('projects')->countDocuments());
        } finally {
            DB::connection('mongodb')->getDatabase()->drop();
            config()->set('database.connections.mongodb.database', $original);
            DB::purge('mongodb');
            MongoProbe::flush();
        }
    }
}

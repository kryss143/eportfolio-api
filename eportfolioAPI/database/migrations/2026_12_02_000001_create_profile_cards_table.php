<?php

use App\Models\ProfileCard;
use App\Support\MongoSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // The profile-card badge content (status, tech stack, years) is a
    // SINGLETON document, modelled on the skills singleton: a unique `key`
    // plus a pre-created row makes create-once semantics race-free.
    public function up(): void
    {
        MongoSchema::createCollection('profile_cards', [
            ['name' => 'uniq_key', 'key' => ['key' => 1], 'unique' => true],
        ]);

        DB::connection('mongodb')->getDatabase()->selectCollection('profile_cards')->updateOne(
            ['key' => ProfileCard::SINGLETON_KEY],
            ['$setOnInsert' => [
                'key' => ProfileCard::SINGLETON_KEY,
                'status' => ProfileCard::STATUS_WORKING,
                'company' => null,
                'techStack' => [],
                'experienceYears' => null,
            ]],
            ['upsert' => true],
        );
    }

    public function down(): void
    {
        MongoSchema::dropCollection('profile_cards');
    }
};

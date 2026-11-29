<?php

use App\Support\MongoSchema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        MongoSchema::createCollection('work_histories');
    }

    public function down(): void
    {
        MongoSchema::dropCollection('work_histories');
    }
};

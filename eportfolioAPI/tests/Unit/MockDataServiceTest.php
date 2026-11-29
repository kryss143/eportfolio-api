<?php

namespace Tests\Unit;

use App\Enums\TechCategory;
use App\Services\MockDataService;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Guards database/mock-data.json, which is what every endpoint serves when
 * MongoDB is unreachable and what ContentSeeder loads into an empty database.
 * These assertions need no database connection, so they run everywhere.
 */
class MockDataServiceTest extends TestCase
{
    public function test_it_exposes_every_collection_the_app_serves(): void
    {
        foreach (['projects', 'blogs', 'tech_skills', 'experiences', 'metrics', 'skills', 'work_histories'] as $collection) {
            $this->assertNotSame([], MockDataService::get($collection), "mock-data.json has no rows for '{$collection}'");
        }
    }

    public function test_every_row_has_a_unique_id(): void
    {
        foreach (['projects', 'blogs', 'tech_skills', 'work_histories'] as $collection) {
            $ids = array_column(MockDataService::get($collection), 'id');

            $this->assertNotContains(null, $ids, "'{$collection}' has a row without an id");
            $this->assertSame($ids, array_unique($ids), "'{$collection}' has duplicate ids");
        }
    }

    public function test_work_history_rows_carry_the_fields_the_resource_serialises(): void
    {
        foreach (MockDataService::get('work_histories') as $row) {
            foreach (['id', 'date', 'title', 'org'] as $key) {
                $this->assertNotEmpty($row[$key] ?? null, "work history '{$row['id']}' is missing '{$key}'");
            }

            $this->assertIsArray($row['bullets'] ?? null, "work history '{$row['id']}' has no bullets array");

            foreach ($row['bullets'] as $bullet) {
                $this->assertTrue(Str::of($bullet)->trim()->isNotEmpty(), "work history '{$row['id']}' has an empty bullet");
            }
        }
    }

    public function test_tech_skill_categories_are_valid_enum_values(): void
    {
        $valid = array_column(TechCategory::cases(), 'value');

        foreach (MockDataService::get('tech_skills') as $row) {
            $this->assertContains(
                $row['category'] ?? null,
                $valid,
                "tech skill '{$row['id']}' has category '".($row['category'] ?? 'null')."', which is not a TechCategory case"
            );
        }
    }
}

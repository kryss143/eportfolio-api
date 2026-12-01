<?php

namespace Tests\Feature;

use App\Enums\TechCategory;
use App\Models\Blog;
use App\Models\TechSkill;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CleansMongoCollections;
use Tests\TestCase;

/**
 * Smoke tests for the admin-dashboard revamp (2026-09-28): every admin page
 * must render through the new utility-based layout/components with no Blade
 * errors. Runs against the live testing cluster
 * (MONGODB_DATABASE=eportfolio_testing) with collections dropped per test —
 * the empty states render from genuinely empty collections.
 */
class AdminDashboardRevampTest extends TestCase
{
    use CleansMongoCollections;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cleanMongoCollections();
        $this->artisan('migrate', ['--force' => true]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'security_questions' => [
                ['key' => 'first_pet', 'answer_hash' => Hash::make('fluffy')],
                ['key' => 'birth_city', 'answer_hash' => Hash::make('springfield')],
                ['key' => 'mother_maiden', 'answer_hash' => Hash::make('smith')],
            ],
        ]);
    }

    public function test_dashboard_renders_new_layout(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin');

        $response->assertOk();
        $response->assertSee('Overview');
        $response->assertSee('Key metrics');
        $response->assertSee('Needs attention');
        $response->assertSee('Tech skills by category');
        $response->assertSee('Recent blog posts');
        $response->assertSee('Recent activity');
        $response->assertSee('aria-label="Main navigation"', false);

        // The redesigned shell renders content exactly once.
        $this->assertSame(
            1,
            substr_count($response->getContent(), 'id="main"'),
            'main landmark must appear exactly once (no duplicated mobile column)'
        );
    }

    public function test_index_pages_render_new_tables(): void
    {
        $admin = $this->admin();

        foreach ([
            '/admin/projects' => 'Add project',
            '/admin/blogs' => 'Add post',
            '/admin/tech-skills' => 'Add skill',
            '/admin/experiences' => 'Add experience',
            '/admin/metrics' => 'Add metric',
            '/admin/activity' => 'Activity Log',
        ] as $url => $marker) {
            $response = $this->actingAs($admin)->get($url);

            $response->assertOk();
            $response->assertSee($marker);
        }
    }

    public function test_dashboard_chart_has_accessible_alternative(): void
    {
        // The labelled bar list lives in the chart branch, which renders only
        // when at least one tech skill exists; seed one so it does.
        TechSkill::create([
            'category' => TechCategory::Backend,
            'logo' => './devicons/php-original.svg',
            'label' => 'PHP',
        ]);

        $response = $this->actingAs($this->admin())->get('/admin');

        $response->assertOk();
        $response->assertSee('Tech skills per category', false); // accessible label on the bar list
        $response->assertSee(route('admin.tech-skills.index', ['category' => 'backend']), false); // each row filters the list
    }

    public function test_dashboard_draft_count_reflects_all_drafts_not_just_recent_posts(): void
    {
        foreach (range(1, 5) as $i) {
            Blog::create([
                'title' => 'Published '.$i,
                'slug' => 'published-'.$i,
                'content' => '<p>x</p>',
                'date' => Carbon::now()->subDays($i),
            ]);
        }

        Blog::create([
            'title' => 'Old draft',
            'slug' => 'old-draft',
            'content' => '<p>x</p>',
            'date' => null,
        ]);
        Blog::where('slug', 'old-draft')->update(['created_at' => Carbon::now()->subDays(30)]);

        $response = $this->actingAs($this->admin())->get('/admin');

        $response->assertOk();
        $response->assertDontSee('All published', false);
        $response->assertSee('1 draft to publish', false);
        $response->assertSee('1 draft blog post unpublished', false);
    }

    public function test_dashboard_shows_persistent_sample_data_marker_when_mongo_unavailable(): void
    {
        $admin = $this->admin();
        $this->pinMongoDown();

        $response = $this->actingAs($admin)->withoutExceptionHandling()->get('/admin');

        $response->assertOk();
        $response->assertSee('Sample data', false);
        $response->assertSee('sample data', false); // banner also present
    }
}

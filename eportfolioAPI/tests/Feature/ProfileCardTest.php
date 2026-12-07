<?php

namespace Tests\Feature;

use App\Models\ProfileCard;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CleansMongoCollections;
use Tests\TestCase;

class ProfileCardTest extends TestCase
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

    public function test_edit_page_hides_company_field_for_open_for_work(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.profile-card.edit'));

        $response->assertOk();
        $response->assertSee('x-show="status === \'working\'"', false);
        $response->assertSee('Open for Work');
    }

    public function test_updating_to_open_for_work_nulls_company(): void
    {
        $admin = $this->admin();
        ProfileCard::singleton()->update(['status' => 'working', 'company' => 'Acme']);

        $this->actingAs($admin)
            ->put(route('admin.profile-card.update'), [
                'status' => 'open_for_work',
                'company' => 'Acme',
                'techStack' => ['PHP'],
                'experienceYears' => 5,
            ])
            ->assertRedirect(route('admin.profile-card.edit'));

        $card = ProfileCard::singleton();

        $this->assertSame('open_for_work', $card->status);
        $this->assertNull($card->company);
        $this->assertSame('Open to Work', $card->statusLabel());
    }

    public function test_updating_to_working_keeps_submitted_company(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.profile-card.update'), [
                'status' => 'working',
                'company' => 'Acme',
                'techStack' => ['PHP'],
                'experienceYears' => 5,
            ])
            ->assertRedirect(route('admin.profile-card.edit'));

        $this->assertSame('Acme', ProfileCard::singleton()->company);
        $this->assertSame('Working at Acme', ProfileCard::singleton()->statusLabel());
    }
}

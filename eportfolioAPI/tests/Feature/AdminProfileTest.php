<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CleansMongoCollections;
use Tests\TestCase;

class AdminProfileTest extends TestCase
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

    public function test_profile_page_renders_edit_toggle_closed_by_default(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.profile'));

        $response->assertOk();
        $response->assertSee("x-data=\"{ editing: false }\"", false);
        $response->assertSee("@click=\"editing = !editing\"", false);
        $response->assertSee('x-show="editing"', false);
        $response->assertSee('Edit');
        $response->assertSee('id="profile-form"', false);
    }

    public function test_profile_page_opens_edit_form_when_validation_errors_exist(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->from(route('admin.profile'))
            ->followingRedirects()
            ->put(route('admin.profile.update'), [
                'name' => '',
                'email' => $admin->email,
            ]);

        $response->assertOk();
        $response->assertSee("x-data=\"{ editing: true }\"", false);
        $response->assertSee('The name field is required.');
    }

    public function test_profile_avatar_upload_stores_data_uri_and_redirects(): void
    {
        $admin = $this->admin();
        $file = UploadedFile::fake()->createWithContent('avatar.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'avatar' => $file,
        ]);

        $response->assertRedirect(route('admin.profile'));
        $response->assertSessionHas('success', 'Profile updated successfully.');

        $admin->refresh();

        $this->assertIsString($admin->avatar);
        $this->assertStringStartsWith('data:image/', $admin->avatar);
        $this->assertSame($admin->avatar, $admin->photo);
        $this->assertSame($admin->avatar, $admin->image);
        $this->assertSame($admin->avatar, $admin->profile_photo);
        $this->assertSame($admin->avatar, $admin->profile_image);
        $this->assertSame($admin->avatar, $admin->avatar_path);
    }

    public function test_profile_edit_form_contains_avatar_hover_upload_control(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.profile'));

        $response->assertOk();

        $content = $response->getContent();
        $editFormPos = strpos($content, 'id="profile-form"');
        $avatarLabelPos = strpos($content, 'for="avatar"');
        $hoverTextPos = strpos($content, 'Hover to upload');

        $this->assertNotFalse($editFormPos, 'profile edit form should be present');
        $this->assertNotFalse($avatarLabelPos, 'avatar upload label should be present');
        $this->assertNotFalse($hoverTextPos, 'hover upload hint should be present');
        $this->assertGreaterThan($editFormPos, $avatarLabelPos, 'avatar upload control should appear within/after the edit form');
        $this->assertGreaterThan($editFormPos, $hoverTextPos, 'hover upload hint should appear within/after the edit form');
    }
}

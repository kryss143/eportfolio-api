<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CleansMongoCollections;
use Tests\TestCase;

class SecurityQuestionPasswordResetTest extends TestCase
{
    use CleansMongoCollections;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cleanMongoCollections();
        $this->artisan('migrate', ['--force' => true]);
    }

    private function enrolledAdmin(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Boss',
            'email' => 'boss@example.com',
            'password' => 'super-secret',
            'is_admin' => true,
            'security_questions' => [
                ['key' => 'first_pet', 'answer_hash' => Hash::make('fluffy')],
                ['key' => 'birth_city', 'answer_hash' => Hash::make('springfield')],
                ['key' => 'mother_maiden', 'answer_hash' => Hash::make('smith')],
            ],
        ], $overrides));
    }

    public function test_unenrolled_admin_redirected_to_enrollment(): void
    {
        $admin = User::create([
            'name' => 'Boss', 'email' => 'boss@example.com',
            'password' => 'super-secret', 'is_admin' => true,
        ]);

        $this->actingAs($admin)->get('/admin')->assertRedirect(route('admin.security-questions.show'));
    }

    public function test_enrollment_saves_questions(): void
    {
        $admin = User::create([
            'name' => 'Boss', 'email' => 'boss@example.com',
            'password' => 'super-secret', 'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.security-questions.store'), [
            'questions' => [
                ['key' => 'first_pet', 'answer' => 'fluffy'],
                ['key' => 'birth_city', 'answer' => 'springfield'],
                ['key' => 'mother_maiden', 'answer' => 'smith'],
            ],
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $admin->refresh();
        $this->assertTrue($admin->hasSecurityQuestions());
    }

    public function test_enrollment_requires_distinct_questions(): void
    {
        $admin = User::create([
            'name' => 'Boss', 'email' => 'boss@example.com',
            'password' => 'super-secret', 'is_admin' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.security-questions.store'), [
            'questions' => [
                ['key' => 'first_pet', 'answer' => 'fluffy'],
                ['key' => 'first_pet', 'answer' => 'fluffy2'],
                ['key' => 'birth_city', 'answer' => 'springfield'],
            ],
        ])->assertSessionHasErrors();
    }

    public function test_change_questions_requires_current_password(): void
    {
        $admin = $this->enrolledAdmin();

        $this->actingAs($admin)->post(route('admin.security-questions.store'), [
            'current_password' => 'wrong-password',
            'questions' => [
                ['key' => 'first_pet', 'answer' => 'fluffy2'],
                ['key' => 'birth_city', 'answer' => 'springfield2'],
                ['key' => 'mother_maiden', 'answer' => 'smith2'],
            ],
        ])->assertSessionHasErrors('current_password');
    }

    public function test_step1_reveals_questions_for_valid_email(): void
    {
        $this->enrolledAdmin();

        $response = $this->post(route('admin.password.email'), ['email' => 'boss@example.com']);
        $response->assertOk();
        $response->assertSee('first pet', false);
    }

    public function test_step1_generic_for_unknown_email(): void
    {
        $this->enrolledAdmin();

        $response = $this->post(route('admin.password.email'), ['email' => 'nobody@example.com']);
        $response->assertSessionHasErrors('email');
    }

    public function test_step2_correct_answers_reset_password(): void
    {
        $this->enrolledAdmin();

        $response = $this->post(route('admin.password.email'), ['email' => 'boss@example.com']);
        $content = $response->getContent();
        preg_match('/name="signed" value="([^"]*)"/', $content, $mSigned);
        preg_match('/name="expires" value="([^"]*)"/', $content, $mExpires);
        $signed = $mSigned[1];
        $expires = $mExpires[1];

        $response = $this->post(route('admin.password.reset'), [
            'email' => 'boss@example.com',
            'signed' => $signed,
            'expires' => $expires,
            'answers' => ['fluffy', 'springfield', 'smith'],
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertRedirect(route('admin.login'));

        $user = User::where('email', 'boss@example.com')->first();
        $this->assertTrue(Hash::check('new-password-123', $user->password));
    }

    public function test_step2_wrong_answer_fails(): void
    {
        $this->enrolledAdmin();

        $response = $this->post(route('admin.password.email'), ['email' => 'boss@example.com']);
        $content = $response->getContent();
        preg_match('/name="signed" value="([^"]*)"/', $content, $mSigned);
        preg_match('/name="expires" value="([^"]*)"/', $content, $mExpires);

        $this->post(route('admin.password.reset'), [
            'email' => 'boss@example.com',
            'signed' => $mSigned[1],
            'expires' => $mExpires[1],
            'answers' => ['wrong', 'springfield', 'smith'],
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasErrors('email');

        $user = User::where('email', 'boss@example.com')->first();
        $this->assertSame(1, $user->failed_reset_attempts);
    }

    public function test_lockout_after_five_failures(): void
    {
        $this->enrolledAdmin();

        $expires = time() + 600;
        $signed = hash_hmac('sha256', 'boss@example.com|'.$expires, (string) config('app.key'));

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.password.reset'), [
                'email' => 'boss@example.com',
                'signed' => $signed,
                'expires' => $expires,
                'answers' => ['wrong', 'wrong', 'wrong'],
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ]);
        }

        $user = User::where('email', 'boss@example.com')->first();
        $this->assertTrue($user->isResetLocked());
    }
}


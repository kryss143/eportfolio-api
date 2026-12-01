<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Auth\User as Authenticatable;

// Users live on MongoDB (users collection, see create_users_table). The base
// Illuminate\Foundation\Auth\User routes Eloquent queries through SQL grammar,
// which crashes on the MongoDB connection ("Call to a member function
// prepare() on null"). The package's auth user adds the DocumentModel trait so
// queries use the MongoDB query builder and document key semantics
// (ObjectId, string keyType).
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'is_admin', 'security_questions', 'failed_reset_attempts', 'reset_locked_until', 'avatar', 'photo', 'image', 'profile_photo', 'profile_image', 'avatar_path'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'security_questions' => 'array',
            'failed_reset_attempts' => 'integer',
            'reset_locked_until' => 'datetime',
        ];
    }

    /**
     * Does the account have the required number of security questions enrolled?
     */
    public function hasSecurityQuestions(): bool
    {
        $qs = $this->security_questions ?? [];

        return is_array($qs) && count($qs) >= (int) config('security_questions.required_count', 3);
    }

    /**
     * Is the account currently locked out of password reset attempts?
     */
    public function isResetLocked(): bool
    {
        return $this->reset_locked_until !== null && $this->reset_locked_until->isFuture();
    }

    /**
     * Record a failed reset attempt; lock the account if threshold reached.
     */
    public function recordFailedReset(): void
    {
        $this->failed_reset_attempts = ($this->failed_reset_attempts ?? 0) + 1;
        $max = (int) config('security_questions.lockout.max_attempts', 5);
        if ($this->failed_reset_attempts >= $max) {
            $minutes = (int) config('security_questions.lockout.minutes', 15);
            $this->reset_locked_until = now()->addMinutes($minutes);
        }
        $this->save();
    }

    /**
     * Clear failed-attempt counter and lockout.
     */
    public function clearResetLockout(): void
    {
        $this->failed_reset_attempts = 0;
        $this->reset_locked_until = null;
        $this->save();
    }
}

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ResetAdminPasswordCommand extends Command
{
    protected $signature = 'admin:reset-password {email? : Admin email to reset}';

    protected $description = 'Reset an admin password and clear security questions/lockout (forces re-enrollment).';

    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('Admin email');

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error("No user found for {$email}.");

            return self::FAILURE;
        }

        $password = $this->secret('New password');
        if (! is_string($password) || $password === '') {
            $this->error('Password cannot be empty.');

            return self::FAILURE;
        }

        $validator = Validator::make(['password' => $password], ['password' => 'min:8']);
        if ($validator->fails()) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        $user->forceFill([
            'password' => Hash::make($password),
            'security_questions' => null,
            'failed_reset_attempts' => 0,
            'reset_locked_until' => null,
        ])->save();

        $this->info("Password reset for {$email}. Security questions cleared — re-enrollment required on next login.");

        return self::SUCCESS;
    }
}

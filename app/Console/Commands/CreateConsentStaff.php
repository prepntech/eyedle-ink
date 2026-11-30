<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateConsentStaff extends Command
{
    protected $signature = 'eyedle:create-staff {email}';

    protected $description = 'Create an Eyedle Ink consent staff account';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        if (Validator::make(['email' => $email], ['email' => 'required|email:rfc|max:254|unique:users'])->fails()) {
            $this->error('Enter a valid email address that is not already in use.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (at least 16 characters)');
        $confirmation = $this->secret('Confirm password');

        if (! is_string($password) || strlen($password) < 16 || strlen($password) > 72 || $password !== $confirmation) {
            $this->error('Passwords must match and contain 16 to 72 bytes.');

            return self::FAILURE;
        }

        $user = new User(['name' => 'Eyedle Ink staff', 'email' => $email, 'password' => $password]);
        $user->is_consent_staff = true;
        $user->save();

        $this->info('Staff account created.');

        return self::SUCCESS;
    }
}

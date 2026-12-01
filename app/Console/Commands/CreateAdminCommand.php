<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create the first administrator account interactively';

    public function handle(): int
    {
        if (User::query()->role('admin')->exists()) {
            $this->error('An administrator already exists.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Name'));
        $email = trim((string) $this->ask('Email'));

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('A valid name and email are required.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('An account with this email already exists.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm password');

        if (! is_string($password) || mb_strlen($password) < 12 || $password !== $confirmation) {
            $this->error('The password must be at least 12 characters and both entries must match.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $email, $password) {
            $role = Role::query()->firstOrCreate([
                'name' => 'admin',
                'guard_name' => 'web',
            ]);

            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);

            $user->assignRole($role);
        });

        $this->info('Administrator account created.');

        return self::SUCCESS;
    }
}

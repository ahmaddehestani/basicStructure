<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {


        DB::transaction(function () : void {
            $role = Role::query()->firstOrCreate([
                'name' => 'admin',
            ]);

            $user = User::query()->create([
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => 'admin',
            ]);

            $user->assignRole($role);
        });

        $this->command?->info('Administrator account created. The password was not displayed.');
    }
}

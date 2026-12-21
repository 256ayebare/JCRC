<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the main administrator from SUPER_ADMIN_* in .env, or updates it if it already exists.
 * Running it again resets that account's password to the one in .env and makes sure it is active.
 */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $config = config('app.super_admin');

        if (blank($config['email']) || blank($config['password'])) {
            $this->command?->warn('SUPER_ADMIN_EMAIL and SUPER_ADMIN_PASSWORD are not set in .env; no main administrator was created.');

            return;
        }

        $user = User::firstOrNew(['email' => strtolower(trim($config['email']))]);
        $user->forceFill([
            'name' => $user->exists ? $user->name : $config['name'],
            'password' => $config['password'],
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $user->syncRoles([User::ROLE_ADMIN]);

        $this->command?->info("Main administrator ready: {$user->email}");
    }
}

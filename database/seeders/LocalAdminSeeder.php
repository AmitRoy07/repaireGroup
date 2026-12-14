<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class LocalAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('LocalAdminSeeder can only run in the local environment.');
        }

        $credentialsPath = database_path('seeders/local-admin.php');

        if (! is_file($credentialsPath)) {
            throw new RuntimeException('Create database/seeders/local-admin.php from local-admin.example.php first.');
        }

        $credentials = require $credentialsPath;

        if (! is_array($credentials)
            || empty($credentials['name'])
            || ! filter_var($credentials['email'] ?? null, FILTER_VALIDATE_EMAIL)
            || strlen($credentials['password'] ?? '') < 14) {
            throw new RuntimeException('Local admin credentials need a name, valid email, and password of at least 14 characters.');
        }

        $user = User::firstOrNew(['email' => $credentials['email']]);
        $user->name = $credentials['name'];
        $user->password = $credentials['password'];
        $user->is_admin = true;
        $user->saveOrFail();

        $this->command?->info('Local administrator is ready for '.$user->email.'.');
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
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
        $employee = is_array($credentials) ? ($credentials['employee'] ?? null) : null;
        $this->validateCredentials($credentials);

        if ($employee !== null) {
            $this->validateCredentials($employee);

            if (strcasecmp($employee['email'], $credentials['email']) === 0) {
                throw new RuntimeException('Use separate email addresses for Super Admin and Employee.');
            }
        }

        DB::transaction(function () use ($credentials, $employee): void {
            $this->saveAccount($credentials, 'owner');

            if ($employee !== null) {
                $this->saveAccount($employee, 'staff');
            }
        });
    }

    private function validateCredentials(mixed $credentials): void
    {
        if (! is_array($credentials)
            || ! is_string($credentials['name'] ?? null)
            || trim($credentials['name']) === ''
            || ! filter_var($credentials['email'] ?? null, FILTER_VALIDATE_EMAIL)
            || ! is_string($credentials['password'] ?? null)
            || strlen($credentials['password']) < 14
            || strlen($credentials['password']) > 72) {
            throw new RuntimeException('Each account needs a name, a valid email, and a password of 14 to 72 bytes.');
        }
    }

    private function saveAccount(array $credentials, string $role): void
    {
        $user = User::firstOrNew(['email' => $credentials['email']]);
        $user->name = $credentials['name'];
        $user->password = $credentials['password'];
        $user->is_admin = true;
        $user->admin_role = $role;
        $user->saveOrFail();

        $this->command?->info('Local account is ready for '.$user->email.'.');
    }
}

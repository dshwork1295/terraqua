<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * CMS accounts are only created when the matching environment variables
     * are present. Never commit real credentials to the repository.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Terraqua',
                'email' => env('TERRAQUA_ADMIN_EMAIL'),
                'password' => env('TERRAQUA_ADMIN_PASSWORD'),
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Publikasi Terraqua',
                'email' => env('TERRAQUA_PUBLIKASI_EMAIL'),
                'password' => env('TERRAQUA_PUBLIKASI_PASSWORD'),
                'role' => UserRole::Publikasi,
            ],
        ];

        foreach ($accounts as $account) {
            if (blank($account['email']) || blank($account['password'])) {
                $this->command?->warn("Akun {$account['role']->label()} dilewati: kredensial seed belum diisi.");

                continue;
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                    'active' => true,
                ],
            );
        }

        $this->call(ContentSeeder::class);
    }
}

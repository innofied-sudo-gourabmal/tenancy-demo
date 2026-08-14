<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'is_superadmin' => true,
            ]
        );

        $tenants = [
            ['name' => 'Alpha Labs', 'domain' => 'alpha.localhost'],
            ['name' => 'Beta Studio', 'domain' => 'beta.localhost'],
            ['name' => 'Gamma Works', 'domain' => 'gamma.localhost'],
        ];

        foreach ($tenants as $tenantData) {
            $tenant = Tenant::firstOrCreate(
                ['name' => $tenantData['name']],
                ['id' => (string) Str::uuid(), 'data' => ['plan' => 'starter']]
            );

            if (! $tenant->domains()->where('domain', $tenantData['domain'])->exists()) {
                $tenant->domains()->create([
                    'domain' => $tenantData['domain'],
                ]);
            }
        }
    }
}

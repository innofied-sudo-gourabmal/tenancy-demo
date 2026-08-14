<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_view_the_dashboard_and_create_tenants(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => bcrypt('password'),
            'is_superadmin' => true,
        ]);

        $this->post('/superadmin/login', [
            'email' => $superAdmin->email,
            'password' => 'password',
        ])->assertRedirect('/superadmin');

        $this->get('/superadmin')
            ->assertOk()
            ->assertSee('Super Admin Panel')
            ->assertSee('Create Tenant');

        $this->post('/superadmin/tenants', [
            'name' => 'Acme Ltd',
            'domain' => 'acme.localhost',
        ])->assertRedirect('/superadmin');

        $this->assertDatabaseHas('tenants', ['name' => 'Acme Ltd']);
        $this->assertDatabaseHas('domains', ['domain' => 'acme.localhost']);
    }
}

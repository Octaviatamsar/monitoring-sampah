<?php

namespace Tests\Feature;

use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_redirect_guests_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.peta'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_demo_admin_can_log_in_and_view_the_dashboard(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post(route('admin.login.process'), [
            'email' => 'admin@monitoring-sampah.test',
            'password' => 'Admin123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('login_admin', true);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_login_rejects_an_incorrect_password(): void
    {
        $this->seed(AdminSeeder::class);

        $this->from(route('admin.login'))
            ->post(route('admin.login.process'), [
                'email' => 'admin@monitoring-sampah.test',
                'password' => 'incorrect',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
    }
}

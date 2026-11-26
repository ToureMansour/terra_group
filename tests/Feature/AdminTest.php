<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/services')->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_and_dashboard_access(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tableau de bord');
    }

    public function test_password_reset_link_opens_the_admin_reset_form(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'admin@example.com']);

        $this->post(route('admin.password.email'), ['email' => 'admin@example.com'])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $url = $notification->toMail($user)->actionUrl;

            $this->assertStringStartsWith(url('/admin/reset-password/'.$notification->token), $url);
            $this->get($url)->assertOk()->assertSee('admin@example.com');

            return true;
        });
    }

    public function test_admin_management_pages_load(): void
    {
        $user = User::factory()->create();

        foreach (['/admin/departments', '/admin/members', '/admin/services', '/admin/trainings', '/admin/projects', '/admin/news', '/admin/messages', '/admin/media', '/admin/settings'] as $path) {
            $this->actingAs($user)->get($path)->assertOk();
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_see_the_landing_page_and_signed_in_users_go_to_the_dashboard(): void
    {
        $this->get('/')->assertOk()->assertSee('Every FYP week')->assertSee(route('login'))->assertDontSee('View demo');

        $this->actingAs(User::factory()->create())->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_demo_buttons_do_nothing_outside_demo_mode(): void
    {
        $this->seed();

        $this->post('/demo/student')->assertNotFound();
        $this->assertGuest();
    }

    public function test_demo_mode_opens_each_sample_account(): void
    {
        config(['logbook.demo' => true]);
        $this->seed();

        $this->get('/')->assertSee('View demo');

        foreach (['student' => 'A192910', 'supervisor' => 'dr.aisyah', 'coordinator' => 'kp'] as $role => $username) {
            $this->post("/demo/{$role}")->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs(User::where('username', $username)->first());
        }

        $this->post('/demo/admin')->assertNotFound();
    }

    public function test_the_demo_bar_shows_after_view_demo_but_not_after_a_normal_login(): void
    {
        config(['logbook.demo' => true]);
        $this->seed();

        $this->post('/login', ['username' => 'A192910', 'password' => 'password']);
        $this->get('/dashboard')->assertOk()->assertDontSee('data-demo-bar', false);

        $this->post('/logout');
        $this->post('/demo/student');
        $this->get('/dashboard')->assertOk()->assertSee('data-demo-bar', false);
    }

    public function test_demo_mode_blocks_account_changes_and_uploads(): void
    {
        config(['logbook.demo' => true]);
        $this->seed();
        $coordinator = User::where('username', 'kp')->first();
        $student = User::where('username', 'A192910')->first();

        $this->actingAs($coordinator)->from('/admin/users')
            ->delete("/admin/users/{$student->id}")
            ->assertRedirect('/admin/users')->assertSessionHasErrors('demo');
        $this->assertModelExists($student);

        $this->actingAs($student)->from('/profile')
            ->put('/profile/password', ['current_password' => 'password', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])
            ->assertSessionHasErrors('demo');

        $this->actingAs($student)->from('/logbooks/create')
            ->post('/logbooks', ['week_no' => 9, 'attachments' => [UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')]])
            ->assertSessionHasErrors('demo');
        $this->assertSame(0, $student->logbooks()->where('week_no', 9)->count());
    }
}

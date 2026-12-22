<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_load_home_page_and_see_login_button(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(__('Equb & Idir Manager'))
            ->assertSee(__('Manage your Equb and Idir easily'))
            ->assertSee(__('Login'))
            ->assertSee(route('login'), false)
            ->assertSee(__('Register'))
            ->assertSee(route('register'), false);
    }

    public function test_home_page_has_language_switcher_and_no_laravel_links(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee(route('language.switch', 'en'), false)
            ->assertSee(route('language.switch', 'am'), false);

        foreach (['Documentation', 'Laracasts', 'Deploy now', 'https://laravel.com'] as $text) {
            $response->assertDontSee($text);
        }
    }

    public function test_authenticated_user_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}

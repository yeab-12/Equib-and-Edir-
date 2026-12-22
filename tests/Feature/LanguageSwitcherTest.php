<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_language_switcher(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('English')
            ->assertSee('Amharic')
            ->assertSee(route('language.switch', 'en'), false)
            ->assertSee(route('language.switch', 'am'), false);
    }

    public function test_switching_to_amharic_translates_the_login_page(): void
    {
        $this->from(route('login'))
            ->get(route('language.switch', 'am'))
            ->assertRedirect(route('login'));

        $this->assertSame('am', session('locale'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('ግባ');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->from(route('login'))
            ->get(route('language.switch', 'fr'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('locale');
    }
}

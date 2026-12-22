<?php

namespace Tests\Feature;

use App\Support\DemoData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiKitTest extends TestCase
{
    use RefreshDatabase;

    public function test_ui_kit_page_loads_and_shows_components(): void
    {
        $response = $this->get(route('ui-kit'));

        $response->assertOk()
            ->assertSee('UI Kit')
            ->assertSee('Total members')
            ->assertSee('Paid')
            ->assertSee('Partial')
            ->assertSee('Late')
            ->assertSee('Unpaid')
            ->assertSee('Record payment')
            ->assertSee('1,500.00 ETB')
            ->assertSee('2026-12-19')
            ->assertSee('Open modal');
    }

    public function test_ui_kit_page_has_no_laravel_default_links(): void
    {
        $response = $this->get(route('ui-kit'));

        $response->assertOk();
        $response->assertDontSee('Documentation');
        $response->assertDontSee('Laracasts');
        $response->assertDontSee('Deploy now');
        $response->assertDontSee('https://laravel.com/docs');
    }

    public function test_demo_role_switcher_updates_session(): void
    {
        $this->get(route('demo.role.switch', 'treasurer'))
            ->assertRedirect();

        $this->assertSame('treasurer', session('demo_role'));
    }

    public function test_demo_menu_pages_return_200_for_each_role(): void
    {
        foreach (array_keys(DemoData::roles()) as $role) {
            $this->withSession(['demo_role' => $role])
                ->get(route('ui-kit'))
                ->assertOk()
                ->assertSee('Demo role');

            foreach (DemoData::menuItems($role) as $item) {
                $this->withSession(['demo_role' => $role])
                    ->get(route($item['route']))
                    ->assertOk()
                    ->assertDontSee('https://laravel.com/docs');
            }
        }
    }
}

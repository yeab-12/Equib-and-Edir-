<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoF2ATest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_pages_load_for_admin_roles(): void
    {
        foreach (['super_admin', 'group_admin', 'treasurer'] as $role) {
            $response = $this->withSession(['demo_role' => $role])->get(route('demo.dashboard'));

            $response->assertOk()
                ->assertSee('Total members')
                ->assertSee('Collected this month')
                ->assertSee('Late members')
                ->assertSee('Upcoming draws')
                ->assertDontSee('https://laravel.com/docs')
                ->assertDontSee('Laracasts');
        }
    }

    public function test_group_pages_load_for_admin_roles(): void
    {
        $routes = [
            route('demo.groups.index'),
            route('demo.groups.create'),
            route('demo.groups.show', 1),
            route('demo.groups.edit', 1),
        ];

        foreach (['super_admin', 'group_admin', 'treasurer'] as $role) {
            foreach ($routes as $url) {
                $this->withSession(['demo_role' => $role])
                    ->get($url)
                    ->assertOk()
                    ->assertDontSee('https://laravel.com/docs')
                    ->assertDontSee('Deploy now');
            }
        }
    }

    public function test_member_pages_load_for_admin_roles(): void
    {
        $routes = [
            route('demo.members.index'),
            route('demo.members.create'),
            route('demo.members.show', 1),
            route('demo.members.edit', 1),
            route('demo.members.import'),
        ];

        foreach (['super_admin', 'group_admin', 'treasurer'] as $role) {
            foreach ($routes as $url) {
                $this->withSession(['demo_role' => $role])
                    ->get($url)
                    ->assertOk()
                    ->assertDontSee('https://laravel.com/docs')
                    ->assertDontSee('Documentation');
            }
        }
    }

    public function test_fake_group_actions_show_success_message(): void
    {
        $this->post(route('demo.groups.store'), [
            'name' => 'Test Group',
            'type' => 'Equb',
            'amount' => 1500,
            'frequency' => 'Weekly',
            'start_date' => '2026-12-21',
        ])
            ->assertRedirect(route('demo.groups.index'))
            ->assertSessionHas('success');

        $this->put(route('demo.groups.update', 1), [
            'name' => 'Test Group',
            'type' => 'Equb',
            'amount' => 1500,
            'frequency' => 'Weekly',
            'start_date' => '2026-12-21',
        ])
            ->assertRedirect(route('demo.groups.show', 1))
            ->assertSessionHas('success');

        $this->delete(route('demo.groups.destroy', 1))
            ->assertRedirect(route('demo.groups.index'))
            ->assertSessionHas('success');
    }

    public function test_fake_member_actions_show_success_message(): void
    {
        $this->post(route('demo.members.store'), [
            'name' => 'Test Member',
            'phone' => '+251911223344',
            'group' => 'Addis Unity Equb',
        ])
            ->assertRedirect(route('demo.members.index'))
            ->assertSessionHas('success');

        $this->put(route('demo.members.update', 1), [
            'name' => 'Test Member',
            'phone' => '+251911223344',
            'group' => 'Addis Unity Equb',
        ])
            ->assertRedirect(route('demo.members.show', 1))
            ->assertSessionHas('success');

        $this->delete(route('demo.members.destroy', 1))
            ->assertRedirect(route('demo.members.index'))
            ->assertSessionHas('success');

        $this->post(route('demo.members.import.store'))
            ->assertRedirect(route('demo.members.index'))
            ->assertSessionHas('success');
    }
}

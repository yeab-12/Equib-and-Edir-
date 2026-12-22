<?php

namespace Tests\Feature;

use App\Support\DemoData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoAllPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, array<int, int|string>> */
    private array $adminRoutes = [
        'demo.groups.index' => [],
        'demo.groups.create' => [],
        'demo.groups.show' => [1],
        'demo.groups.edit' => [1],
        'demo.members.index' => [],
        'demo.members.import' => [],
        'demo.members.create' => [],
        'demo.members.show' => [1],
        'demo.members.edit' => [1],
        'demo.contributions.index' => [],
        'demo.payouts.index' => [],
        'demo.claims.index' => [],
        'demo.claims.create' => [],
        'demo.claims.show' => [1],
        'demo.expenses.index' => [],
        'demo.sms.index' => [],
        'demo.reports.index' => [],
        'demo.audit.index' => [],
        'demo.settings.index' => [],
    ];

    /** @var array<string, array<int, int|string>> */
    private array $memberRoutes = [
        'demo.member.contributions' => [],
        'demo.member.receipts' => [],
        'demo.member.group' => [],
        'demo.member.profile' => [],
    ];

    /** @var array<string, array<int, int|string>> */
    private array $sharedRoutes = [
        'demo.dashboard' => [],
        'demo.draws.index' => [],
        'demo.draws.history' => [],
        'demo.draws.certificate' => [1],
        'demo.announcements.index' => [],
        'demo.contributions.receipt' => [1],
        'ui-kit' => [],
    ];

    public function test_every_role_can_open_allowed_demo_pages_without_default_strings(): void
    {
        foreach (array_keys(DemoData::roles()) as $role) {
            foreach ($this->allowedRoutes($role) as $name => $parameters) {
                $response = $this->withSession(['demo_role' => $role])->get(route($name, $parameters));

                $response->assertOk();
                $body = $response->getContent();
                $this->assertStringNotContainsString('Screen coming next', $body);
                $this->assertStringNotContainsString('Laracasts', $body);
                $this->assertStringNotContainsString('Deploy now', $body);
            }
        }
    }

    public function test_member_cannot_open_admin_pages(): void
    {
        foreach ($this->adminRoutes as $name => $parameters) {
            $this->withSession(['demo_role' => 'member'])
                ->get(route($name, $parameters))
                ->assertForbidden()
                ->assertSee('Access denied');
        }
    }

    public function test_admin_roles_cannot_open_member_pages(): void
    {
        foreach (['super_admin', 'group_admin', 'treasurer'] as $role) {
            foreach ($this->memberRoutes as $name => $parameters) {
                $this->withSession(['demo_role' => $role])
                    ->get(route($name, $parameters))
                    ->assertForbidden();
            }
        }
    }

    public function test_every_sidebar_link_returns_200_for_each_role(): void
    {
        foreach (array_keys(DemoData::roles()) as $role) {
            $response = $this->withSession(['demo_role' => $role])
                ->get(route('demo.dashboard'))
                ->assertOk();

            preg_match('/<aside\b[^>]*>.*?<\/aside>/s', $response->getContent(), $aside);
            $this->assertNotEmpty($aside[0] ?? null);

            preg_match_all('/href="([^"]+)"/', $aside[0], $matches);
            $urls = array_values(array_unique($matches[1] ?? []));
            $this->assertNotEmpty($urls);

            foreach ($urls as $url) {
                $path = parse_url($url, PHP_URL_PATH);
                $this->assertIsString($path);

                $this->withSession(['demo_role' => $role])
                    ->get($path)
                    ->assertOk();
            }
        }
    }

    public function test_amharic_is_applied_on_every_demo_page(): void
    {
        foreach (array_keys(DemoData::roles()) as $role) {
            foreach ($this->allowedRoutes($role) as $name => $parameters) {
                $response = $this->withSession(['demo_role' => $role, 'locale' => 'am'])
                    ->get(route($name, $parameters));

                $response->assertOk()
                    ->assertSee('የሙከራ ሚና', false);

                $body = $response->getContent();
                $this->assertStringNotContainsString('Screen coming next', $body);
                $this->assertStringNotContainsString('Laracasts', $body);
                $this->assertStringNotContainsString('Deploy now', $body);
            }
        }
    }

    public function test_custom_error_pages_are_in_the_same_design(): void
    {
        foreach ([403, 404, 419, 500] as $code) {
            $view = view("errors.{$code}")->render();

            $this->assertStringContainsString('Equb &amp; Idir Manager - Demo version', $view);
            $this->assertStringNotContainsString('Laracasts', $view);
            $this->assertStringNotContainsString('Deploy now', $view);
        }
    }

    /**
     * @return array<string, array<int, int|string>>
     */
    private function allowedRoutes(string $role): array
    {
        $routes = $this->sharedRoutes;

        foreach (DemoData::menuItems($role) as $item) {
            $routes[$item['route']] = [];
        }

        foreach ($role === 'member' ? $this->memberRoutes : $this->adminRoutes as $name => $parameters) {
            $routes[$name] = $parameters;
        }

        return $routes;
    }
}

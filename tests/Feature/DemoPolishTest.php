<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoPolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok(): void
    {
        $this->get('/health')
            ->assertOk()
            ->assertJson(['status' => 'ok']);
    }

    public function test_global_search_returns_member_group_and_transaction_results(): void
    {
        $member = $this->getJson(route('demo.search', ['q' => 'Abebe']));
        $member->assertOk()->assertJsonFragment(['type' => 'Member']);
        $this->assertStringContainsString('Abebe', $member->json('results.0.title'));

        $group = $this->getJson(route('demo.search', ['q' => 'Mercy']));
        $group->assertOk()->assertJsonFragment(['type' => 'Group']);

        $txn = $this->getJson(route('demo.search', ['q' => 'TXN-']));
        $txn->assertOk()->assertJsonFragment(['type' => 'Transaction']);
    }

    public function test_dashboard_filters_by_group_and_period(): void
    {
        $response = $this->withSession(['demo_role' => 'super_admin'])
            ->get(route('demo.dashboard', ['group' => '1', 'period' => '3m']));

        $response->assertOk()
            ->assertSee('Addis Unity Equb')
            ->assertSee('Last 3 months')
            ->assertDontSee('Mercy Idir claim submitted');
    }

    public function test_reports_filters_by_group_and_custom_date_range(): void
    {
        $response = $this->withSession(['demo_role' => 'super_admin'])
            ->get(route('demo.reports.index', [
                'type' => 'collection',
                'period' => 'custom',
                'group' => 'Mercy Idir',
                'from' => '2026-12-01',
                'to' => '2026-12-31',
            ]));

        $response->assertOk()
            ->assertSee('Mercy Idir')
            ->assertSee('Dawit Bekele')
            ->assertSee('Showing 2 demo records');
    }

    public function test_demo_actions_remain_demo_only_and_redirect_with_message(): void
    {
        $this->withSession(['demo_role' => 'super_admin'])
            ->post(route('demo.contributions.store'), [
                'member' => 'Abebe Kebede',
                'amount' => 1500,
                'date' => '2026-12-24',
                'method' => 'Cash',
            ])
            ->assertRedirect(route('demo.contributions.index'))
            ->assertSessionHas('success');

        $this->withSession(['demo_role' => 'super_admin'])
            ->post(route('demo.sms.send'), [
                'audience' => 'all',
                'message' => 'Test announcement message',
            ])
            ->assertRedirect(route('demo.sms.index'))
            ->assertSessionHas('success');
    }

    public function test_member_cannot_post_admin_demo_actions(): void
    {
        $this->withSession(['demo_role' => 'member'])
            ->post(route('demo.groups.store'), [
                'name' => 'Test',
                'type' => 'Equb',
                'amount' => 100,
                'frequency' => 'Weekly',
                'start_date' => '2026-12-21',
            ])
            ->assertForbidden();
    }
}

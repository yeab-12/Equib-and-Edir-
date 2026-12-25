<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $role = session('demo_role', 'super_admin');

        if ($role === 'member') {
            return view('demo.member.dashboard', [
                'data' => DemoData::memberDashboard(),
                'upcomingDraws' => DemoData::upcomingDraws(),
                'announcements' => DemoData::announcements(),
            ]);
        }

        $groups = collect(DemoData::groups())->pluck('name', 'id')->all();
        $selectedGroup = (string) $request->query('group', 'all');
        if ($selectedGroup !== 'all' && ! isset($groups[$selectedGroup])) {
            $selectedGroup = 'all';
        }
        $groupName = $selectedGroup !== 'all' ? $groups[$selectedGroup] : null;

        $period = (string) $request->query('period', '6m');
        if (! in_array($period, ['1m', '3m', '6m', '12m'], true)) {
            $period = '6m';
        }

        return view('demo.dashboard', [
            'stats' => DemoData::dashboardStats($groupName),
            'collectionChart' => DemoData::collectionChart($period, $groupName),
            'paidVsUnpaidChart' => DemoData::paidVsUnpaidChart($groupName),
            'groupComparisonChart' => DemoData::groupComparisonChart($groupName),
            'groupChartColors' => array_map(
                fn ($i) => $i % 2 === 0 ? '#064E3B' : '#F5B91B',
                range(0, max(0, count(DemoData::groupComparisonChart($groupName)['labels']) - 1)),
            ),
            'financialOverviewChart' => DemoData::financialOverviewChart(),
            'lateMembers' => DemoData::filterByGroup(DemoData::lateMembers(), $groupName),
            'upcomingDraws' => DemoData::filterByGroup(DemoData::upcomingDraws(), $groupName),
            'recentTransactions' => DemoData::recentTransactions($groupName),
            'recentActivities' => DemoData::recentActivities($groupName),
            'groups' => $groups,
            'selectedGroup' => $selectedGroup,
            'period' => $period,
            'groupName' => $groupName,
        ]);
    }
}

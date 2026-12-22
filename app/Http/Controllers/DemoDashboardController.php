<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\View\View;

class DemoDashboardController extends Controller
{
    public function __invoke(): View
    {
        $role = session('demo_role', 'super_admin');

        if ($role === 'member') {
            return view('demo.member.dashboard', [
                'data' => DemoData::memberDashboard(),
                'upcomingDraws' => DemoData::upcomingDraws(),
                'announcements' => DemoData::announcements(),
            ]);
        }

        return view('demo.dashboard', [
            'stats' => DemoData::dashboardStats(),
            'collectionChart' => DemoData::collectionChart(),
            'paidVsUnpaidChart' => DemoData::paidVsUnpaidChart(),
            'lateMembers' => DemoData::lateMembers(),
            'upcomingDraws' => DemoData::upcomingDraws(),
        ]);
    }
}

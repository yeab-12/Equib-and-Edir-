<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoPageController extends Controller
{
    public function __invoke(Request $request, string $page = 'dashboard'): View
    {
        $role = session('demo_role', 'super_admin');
        $titles = [
            'dashboard' => 'Dashboard',
            'groups' => 'Groups',
            'members' => 'Members',
            'contributions' => 'Contributions',
            'draws' => 'Draws',
            'payouts' => 'Payouts',
            'claims' => 'Idir Claims',
            'expenses' => 'Expenses',
            'sms' => 'SMS',
            'reports' => 'Reports',
            'announcements' => 'Announcements',
            'settings' => 'Settings',
        ];

        abort_unless(array_key_exists($page, $titles), 404);

        return view('demo.placeholder', [
            'pageTitle' => $titles[$page],
            'demoRole' => $role,
            'notifications' => DemoData::notifications(),
        ]);
    }
}

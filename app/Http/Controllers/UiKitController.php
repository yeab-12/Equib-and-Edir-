<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\View\View;

class UiKitController extends Controller
{
    public function __invoke(): View
    {
        return view('ui-kit', [
            'demoRole' => session('demo_role', 'super_admin'),
            'groups' => DemoData::groups(),
            'members' => DemoData::members(),
            'contributions' => DemoData::contributions(),
        ]);
    }
}

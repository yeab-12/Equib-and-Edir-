<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DemoRoleController extends Controller
{
    public function __invoke(Request $request, string $role): RedirectResponse
    {
        if (! array_key_exists($role, DemoData::roles())) {
            abort(404);
        }

        $request->session()->put('demo_role', $role);

        return redirect()->back();
    }
}

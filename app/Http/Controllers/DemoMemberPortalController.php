<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoMemberPortalController extends Controller
{
    public function contributions(): View
    {
        return view('demo.member.contributions', [
            'rows' => DemoData::memberHistory(1),
            'member' => DemoData::member(1),
        ]);
    }

    public function receipts(): View
    {
        return view('demo.member.receipts', [
            'receipts' => DemoData::myReceipts(),
        ]);
    }

    public function group(): View
    {
        $group = DemoData::group(1);
        return view('demo.member.group', [
            'group' => $group,
            'members' => DemoData::groupMembers(1),
            'rounds' => DemoData::groupRounds(1),
        ]);
    }

    public function profile(): View
    {
        return view('demo.member.profile', [
            'member' => DemoData::member(1),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^\+2519\d{8}$/'],
        ]);

        return redirect()->route('demo.member.profile')->with('success', __('Profile updated. (Demo only, nothing was saved.)'));
    }
}

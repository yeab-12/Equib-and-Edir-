<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoMemberController extends Controller
{
    public function index(): View
    {
        return view('demo.members.index', [
            'members' => DemoData::members(),
            'groups' => DemoData::groups(),
        ]);
    }

    public function create(): View
    {
        return view('demo.members.form', [
            'member' => null,
            'groups' => DemoData::groups(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^\+2519\d{8}$/'],
            'email' => ['nullable', 'email'],
            'group' => ['required', 'string'],
            'role' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        return redirect()->route('demo.members.index')->with('success', __('Member saved successfully. (Demo only, nothing was saved.)'));
    }

    public function show(int $member): View
    {
        $memberData = DemoData::member($member) ?? DemoData::member(1);

        return view('demo.members.show', [
            'member' => $memberData,
            'history' => DemoData::memberHistory($memberData['id']),
        ]);
    }

    public function edit(int $member): View
    {
        $memberData = DemoData::member($member) ?? DemoData::member(1);

        return view('demo.members.form', [
            'member' => $memberData,
            'groups' => DemoData::groups(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, int $member): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^\+2519\d{8}$/'],
            'email' => ['nullable', 'email'],
            'group' => ['required', 'string'],
            'role' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        return redirect()->route('demo.members.show', $member)->with('success', __('Member updated successfully. (Demo only, nothing was saved.)'));
    }

    public function destroy(int $member): RedirectResponse
    {
        return redirect()->route('demo.members.index')->with('success', __('Member deleted successfully. (Demo only, nothing was deleted.)'));
    }

    public function import(): View
    {
        return view('demo.members.import', [
            'importErrors' => DemoData::importErrors(),
        ]);
    }

    public function importStore(): RedirectResponse
    {
        return redirect()->route('demo.members.index')->with('success', __('Import completed. (Demo only, nothing was saved.)'));
    }
}

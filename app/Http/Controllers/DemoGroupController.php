<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoGroupController extends Controller
{
    public function index(): View
    {
        return view('demo.groups.index', [
            'groups' => DemoData::groups(),
        ]);
    }

    public function create(): View
    {
        return view('demo.groups.form', [
            'group' => null,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'frequency' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        return redirect()->route('demo.groups.index')->with('success', __('Group saved successfully. (Demo only, nothing was saved.)'));
    }

    public function show(int $group): View
    {
        $groupData = DemoData::group($group) ?? DemoData::groups()[0];

        return view('demo.groups.show', [
            'group' => $groupData,
            'groupMembers' => DemoData::groupMembers($groupData['id']),
            'rounds' => DemoData::groupRounds($groupData['id']),
            'contributions' => DemoData::contributions(),
        ]);
    }

    public function edit(int $group): View
    {
        $groupData = DemoData::group($group) ?? DemoData::groups()[0];

        return view('demo.groups.form', [
            'group' => $groupData,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, int $group): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'frequency' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        return redirect()->route('demo.groups.show', $group)->with('success', __('Group updated successfully. (Demo only, nothing was saved.)'));
    }

    public function destroy(int $group): RedirectResponse
    {
        return redirect()->route('demo.groups.index')->with('success', __('Group deleted successfully. (Demo only, nothing was deleted.)'));
    }
}

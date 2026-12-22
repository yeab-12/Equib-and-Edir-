<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoContributionController extends Controller
{
    public function index(): View
    {
        return view('demo.contributions.index', [
            'contributions' => DemoData::contributions(),
            'groups' => DemoData::groups(),
            'members' => DemoData::members(),
            'penalties' => DemoData::penalties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'member' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'method' => ['required', 'string'],
            'date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:100'],
            'receipt_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        return redirect()->route('demo.contributions.index')->with('success', __('Payment recorded successfully. (Demo only, nothing was saved.)'));
    }

    public function receipt(int $contribution): View
    {
        return view('demo.contributions.receipt', [
            'receipt' => DemoData::receipt($contribution),
        ]);
    }

    public function waive(Request $request, int $penalty): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'min:3'],
        ]);

        return redirect()->route('demo.contributions.index')->with('success', __('Penalty waived successfully. (Demo only, nothing was saved.)'));
    }
}

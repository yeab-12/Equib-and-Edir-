<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoPayoutController extends Controller
{
    public function index(): View
    {
        return view('demo.payouts.index', [
            'payouts' => DemoData::payouts(),
        ]);
    }

    public function markPaid(Request $request, int $payout): RedirectResponse
    {
        $request->validate([
            'method' => ['required', 'string'],
            'reference' => ['nullable', 'string', 'max:100'],
            'paid_date' => ['required', 'date'],
        ]);

        return redirect()->route('demo.payouts.index')->with('success', __('Payout marked as paid. (Demo only, nothing was saved.)'));
    }
}

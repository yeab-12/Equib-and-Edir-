<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoDrawController extends Controller
{
    public function index(): View
    {
        $draw = DemoData::upcomingDraws()[0];

        return view('demo.draws.index', [
            'draw' => $draw,
            'eligible' => DemoData::eligibleMembers(),
            'role' => session('demo_role', 'super_admin'),
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'winner' => ['required', 'string', 'max:100'],
            'round' => ['required', 'string', 'max:50'],
        ]);

        return redirect()->route('demo.draws.index')->with('success', __('Winner confirmed. (Demo only, nothing was saved.)'));
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        return redirect()->route('demo.draws.index')->with('success', __('Draw cancelled. (Demo only, nothing was saved.)'));
    }

    public function history(): View
    {
        return view('demo.draws.history', [
            'winners' => DemoData::winnerHistory(),
        ]);
    }

    public function certificate(int $winner): View
    {
        $record = DemoData::winner($winner);

        abort_unless($record, 404);

        return view('demo.draws.certificate', [
            'winner' => $record,
        ]);
    }
}

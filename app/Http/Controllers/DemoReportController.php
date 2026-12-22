<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoReportController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'collection');
        $allowed = ['collection', 'unpaid', 'penalty', 'payout', 'statement', 'summary', 'fund', 'audit'];
        if (! in_array($type, $allowed, true)) {
            $type = 'collection';
        }

        return view('demo.reports.index', [
            'type' => $type,
            'rows' => DemoData::reportRows($type),
            'groups' => DemoData::groups(),
        ]);
    }

    public function export(Request $request): RedirectResponse
    {
        $format = $request->input('format', 'PDF');
        return redirect()->route('demo.reports.index', ['type' => $request->input('type', 'collection')])
            ->with('success', __(':format export is ready in the real version. (Demo only.)', ['format' => strtoupper($format)]));
    }
}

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

        $period = (string) $request->query('period', 'monthly');
        if (! in_array($period, ['weekly', 'monthly', 'quarterly', 'yearly', 'custom'], true)) {
            $period = 'monthly';
        }

        $group = (string) $request->query('group', 'all');
        $groupNames = collect(DemoData::groups())->pluck('name')->all();
        if ($group !== 'all' && ! in_array($group, $groupNames, true)) {
            $group = 'all';
        }

        // Demo reference date: 24 Dec 2026.
        [$from, $to] = match ($period) {
            'weekly' => ['2026-12-18', '2026-12-24'],
            'quarterly' => ['2026-10-01', '2026-12-31'],
            'yearly' => ['2026-01-01', '2026-12-31'],
            'custom' => [
                (string) $request->query('from', '2026-12-01'),
                (string) $request->query('to', '2026-12-31'),
            ],
            default => ['2026-12-01', '2026-12-31'],
        };

        if (strtotime($from) === false) {
            $from = '2026-12-01';
        }
        if (strtotime($to) === false) {
            $to = '2026-12-31';
        }
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $rows = DemoData::reportRows($type);

        if ($group !== 'all') {
            $rows = array_values(array_filter(
                $rows,
                fn (array $row) => ! isset($row['group']) || $row['group'] === $group
            ));
        }

        $rows = array_values(array_filter($rows, function (array $row) use ($from, $to) {
            $date = $row['date'] ?? $row['due_date'] ?? null;
            if (! $date || strlen($date) < 10) {
                return true;
            }
            $day = substr($date, 0, 10);

            return $day >= $from && $day <= $to;
        }));

        return view('demo.reports.index', [
            'type' => $type,
            'period' => $period,
            'group' => $group,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'groups' => DemoData::groups(),
        ]);
    }

    public function export(Request $request): RedirectResponse
    {
        $format = $request->input('format', 'PDF');

        return redirect()->route('demo.reports.index', array_filter([
            'type' => $request->input('type', 'collection'),
            'period' => $request->input('period'),
            'group' => $request->input('group'),
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ], fn ($v) => $v !== null && $v !== ''))
            ->with('success', __(':format export is ready in the real version. (Demo only.)', ['format' => strtoupper($format)]));
    }
}

<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class DemoExpenseController extends Controller {
    public function index(): View {
        return view('demo.expenses.index', ['expenses' => DemoData::expenses(), 'fund' => DemoData::fundSummary(), 'chart' => DemoData::fundChart()]);
    }
    public function store(Request $request): RedirectResponse {
        $request->validate(['category'=>['required'],'amount'=>['required','numeric','gt:0'],'date'=>['required','date'],'description'=>['nullable','string']]);
        return redirect()->route('demo.expenses.index')->with('success', __('Expense saved successfully. (Demo only, nothing was saved.)'));
    }
}

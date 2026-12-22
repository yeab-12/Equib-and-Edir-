<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class DemoClaimController extends Controller {
    public function index(): View {
        return view('demo.claims.index', ['claims' => DemoData::claims()]);
    }
    public function create(): View {
        return view('demo.claims.create', ['members' => DemoData::members(), 'groups' => DemoData::groups()]);
    }
    public function store(Request $request): RedirectResponse {
        $request->validate(['member'=>['required'],'group'=>['required'],'type'=>['required'],'amount'=>['required','numeric','gt:0'],'description'=>['required','min:5']]);
        return redirect()->route('demo.claims.index')->with('success', __('Claim submitted successfully. (Demo only, nothing was saved.)'));
    }
    public function show(int $claim): View {
        $data = DemoData::claim($claim) ?? DemoData::claim(1);
        return view('demo.claims.show', ['claim' => $data]);
    }
    public function approve(Request $request, int $claim): RedirectResponse {
        return redirect()->route('demo.claims.show', $claim)->with('success', __('Claim approved. (Demo only, nothing was saved.)'));
    }
    public function reject(Request $request, int $claim): RedirectResponse {
        $request->validate(['reason' => ['required','string','min:3']]);
        return redirect()->route('demo.claims.show', $claim)->with('success', __('Claim rejected. (Demo only, nothing was saved.)'));
    }
}

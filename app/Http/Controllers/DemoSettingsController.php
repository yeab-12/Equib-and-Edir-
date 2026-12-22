<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class DemoSettingsController extends Controller {
    public function index(): View {
        return view('demo.settings.index', [
            'users' => DemoData::users(),
            'groups' => DemoData::groups(),
            'subscriptions' => DemoData::subscriptions(),
        ]);
    }
    public function update(Request $request): RedirectResponse {
        return redirect()->route('demo.settings.index')->with('success', __('Settings saved. (Demo only, nothing was saved.)'));
    }
}

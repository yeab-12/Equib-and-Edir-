<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class DemoSmsController extends Controller {
    public function index(): View {
        return view('demo.sms.index', ['templates' => DemoData::smsTemplates(), 'logs' => DemoData::smsLogs(), 'members' => DemoData::members()]);
    }
    public function storeTemplate(Request $request): RedirectResponse {
        $request->validate(['name'=>['required'],'message_en'=>['required'],'message_am'=>['required']]);
        return redirect()->route('demo.sms.index')->with('success', __('SMS template saved. (Demo only, nothing was saved.)'));
    }
    public function send(Request $request): RedirectResponse {
        $request->validate(['audience'=>['required'],'message'=>['required','min:5']]);
        return redirect()->route('demo.sms.index')->with('success', __('Announcement SMS sent. (Demo only, nothing was sent.)'));
    }
}

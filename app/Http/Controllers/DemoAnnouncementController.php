<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class DemoAnnouncementController extends Controller {
    public function index(): View {
        return view('demo.announcements.index', ['announcements' => DemoData::announcements(), 'minutes' => DemoData::meetingMinutes(), 'groups' => DemoData::groups()]);
    }
    public function store(Request $request): RedirectResponse {
        $request->validate(['title'=>['required'],'body'=>['required','min:5'],'group'=>['required']]);
        return redirect()->route('demo.announcements.index')->with('success', __('Announcement posted. (Demo only, nothing was saved.)'));
    }
}

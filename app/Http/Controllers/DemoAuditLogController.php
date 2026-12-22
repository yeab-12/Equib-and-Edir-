<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\View\View;
class DemoAuditLogController extends Controller {
    public function index(): View {
        return view('demo.audit.index', ['logs' => DemoData::auditLogs()]);
    }
}

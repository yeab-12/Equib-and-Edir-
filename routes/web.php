<?php

use App\Http\Controllers\DemoAnnouncementController;
use App\Http\Controllers\DemoAuditLogController;
use App\Http\Controllers\DemoClaimController;
use App\Http\Controllers\DemoContributionController;
use App\Http\Controllers\DemoDashboardController;
use App\Http\Controllers\DemoDrawController;
use App\Http\Controllers\DemoExpenseController;
use App\Http\Controllers\DemoGroupController;
use App\Http\Controllers\DemoMemberController;
use App\Http\Controllers\DemoMemberPortalController;
use App\Http\Controllers\DemoPageController;
use App\Http\Controllers\DemoPayoutController;
use App\Http\Controllers\DemoReportController;
use App\Http\Controllers\DemoRoleController;
use App\Http\Controllers\DemoSearchController;
use App\Http\Controllers\DemoSettingsController;
use App\Http\Controllers\DemoSmsController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UiKitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'demo' => (bool) config('app.demo'),
    ]);
})->name('health');

Route::get('/language/{locale}', LanguageController::class)->name('language.switch');
Route::get('/demo/role/{role}', DemoRoleController::class)->name('demo.role.switch');
Route::get('/ui-kit', UiKitController::class)->name('ui-kit');

Route::prefix('demo')->name('demo.')->group(function () {
    Route::get('/dashboard', DemoDashboardController::class)->name('dashboard');
    Route::get('/search', DemoSearchController::class)->name('search');

    Route::middleware('demo.role:super_admin,group_admin,treasurer')->group(function () {
        Route::get('/groups', [DemoGroupController::class, 'index'])->name('groups.index');
        Route::get('/groups/create', [DemoGroupController::class, 'create'])->name('groups.create');
        Route::post('/groups', [DemoGroupController::class, 'store'])->name('groups.store');
        Route::get('/groups/{group}', [DemoGroupController::class, 'show'])->name('groups.show');
        Route::get('/groups/{group}/edit', [DemoGroupController::class, 'edit'])->name('groups.edit');
        Route::put('/groups/{group}', [DemoGroupController::class, 'update'])->name('groups.update');
        Route::delete('/groups/{group}', [DemoGroupController::class, 'destroy'])->name('groups.destroy');

        Route::get('/members', [DemoMemberController::class, 'index'])->name('members.index');
        Route::get('/members/import', [DemoMemberController::class, 'import'])->name('members.import');
        Route::post('/members/import', [DemoMemberController::class, 'importStore'])->name('members.import.store');
        Route::get('/members/create', [DemoMemberController::class, 'create'])->name('members.create');
        Route::post('/members', [DemoMemberController::class, 'store'])->name('members.store');
        Route::get('/members/{member}', [DemoMemberController::class, 'show'])->name('members.show');
        Route::get('/members/{member}/edit', [DemoMemberController::class, 'edit'])->name('members.edit');
        Route::put('/members/{member}', [DemoMemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{member}', [DemoMemberController::class, 'destroy'])->name('members.destroy');

        Route::get('/contributions', [DemoContributionController::class, 'index'])->name('contributions.index');
        Route::post('/contributions', [DemoContributionController::class, 'store'])->name('contributions.store');
        Route::post('/contributions/penalties/{penalty}/waive', [DemoContributionController::class, 'waive'])->name('contributions.penalties.waive');

        Route::get('/payouts', [DemoPayoutController::class, 'index'])->name('payouts.index');
        Route::post('/payouts/{payout}/mark-paid', [DemoPayoutController::class, 'markPaid'])->name('payouts.mark-paid');

        Route::get('/claims', [DemoClaimController::class, 'index'])->name('claims.index');
        Route::get('/claims/create', [DemoClaimController::class, 'create'])->name('claims.create');
        Route::post('/claims', [DemoClaimController::class, 'store'])->name('claims.store');
        Route::get('/claims/{claim}', [DemoClaimController::class, 'show'])->name('claims.show');
        Route::post('/claims/{claim}/approve', [DemoClaimController::class, 'approve'])->name('claims.approve');
        Route::post('/claims/{claim}/reject', [DemoClaimController::class, 'reject'])->name('claims.reject');

        Route::get('/expenses', [DemoExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [DemoExpenseController::class, 'store'])->name('expenses.store');

        Route::get('/sms', [DemoSmsController::class, 'index'])->name('sms.index');
        Route::post('/sms/templates', [DemoSmsController::class, 'storeTemplate'])->name('sms.templates.store');
        Route::post('/sms/send', [DemoSmsController::class, 'send'])->name('sms.send');

        Route::get('/reports', [DemoReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/export', [DemoReportController::class, 'export'])->name('reports.export');

        Route::get('/audit-log', [DemoAuditLogController::class, 'index'])->name('audit.index');
    });

    Route::get('/contributions/{contribution}/receipt', [DemoContributionController::class, 'receipt'])->name('contributions.receipt');

    Route::get('/draws', [DemoDrawController::class, 'index'])->name('draws.index');
    Route::get('/draws/history', [DemoDrawController::class, 'history'])->name('draws.history');
    Route::get('/draws/{winner}/certificate', [DemoDrawController::class, 'certificate'])->name('draws.certificate');
    Route::middleware('demo.role:super_admin,group_admin,treasurer')->group(function () {
        Route::post('/draws/confirm', [DemoDrawController::class, 'confirm'])->name('draws.confirm');
        Route::post('/draws/cancel', [DemoDrawController::class, 'cancel'])->name('draws.cancel');
    });

    Route::get('/announcements', [DemoAnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [DemoAnnouncementController::class, 'store'])->middleware('demo.role:super_admin,group_admin,treasurer')->name('announcements.store');

    Route::middleware('demo.role:super_admin,group_admin,treasurer')->group(function () {
        Route::get('/settings', [DemoSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [DemoSettingsController::class, 'update'])->name('settings.update');
    });

    Route::middleware('demo.role:member')->group(function () {
        Route::get('/my-contributions', [DemoMemberPortalController::class, 'contributions'])->name('member.contributions');
        Route::get('/my-receipts', [DemoMemberPortalController::class, 'receipts'])->name('member.receipts');
        Route::get('/my-group', [DemoMemberPortalController::class, 'group'])->name('member.group');
        Route::get('/my-profile', [DemoMemberPortalController::class, 'profile'])->name('member.profile');
        Route::post('/my-profile', [DemoMemberPortalController::class, 'updateProfile'])->name('member.profile.update');
    });
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

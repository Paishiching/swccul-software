<?php

use Illuminate\Support\Facades\Route;
//admin backend

use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\UserController;
use App\Http\Controllers\backend\RoleController;
use App\Http\Controllers\backend\MemberController;
use App\Http\Controllers\backend\TransactionController;
use App\Http\Controllers\backend\LoanController;
use App\Http\Controllers\backend\NoticeController;
use App\Http\Controllers\backend\DocumentController;
use App\Http\Controllers\backend\ReportController;
use App\Http\Controllers\backend\SettingController;
use App\Http\Controllers\backend\BackupController;
use App\Http\Controllers\backend\MeetingController;
use App\Http\Controllers\backend\NotificationController;
use App\Http\Controllers\backend\ProfitDistributionController;


//members
use App\Http\Controllers\member\MemberAuthController;
use App\Http\Controllers\member\MemberPortalController;
use App\Http\Controllers\PublicLoanRequestController;
use App\Http\Controllers\ExternalLoanPortalController;
use App\Http\Controllers\PublicMemberDepositController;
use App\Http\Controllers\PublicExternalLoanPaymentController;


// ── Member Utility (No Auth needed) ────────────────────
Route::get('/loan-request', [PublicLoanRequestController::class, 'create'])->name('public-loans.create');
Route::get('/loan-request/members', [PublicLoanRequestController::class, 'searchMembers'])->middleware('throttle:30,1')->name('public-loans.members');
Route::post('/loan-request', [PublicLoanRequestController::class, 'store'])->middleware('throttle:10,1')->name('public-loans.store');
Route::get('/loan-request/{token}/receipt', [PublicLoanRequestController::class, 'receipt'])->where('token', '[A-Za-z0-9]+')->name('public-loans.receipt');
Route::get('/member-deposit', [PublicMemberDepositController::class, 'create'])->name('public-deposits.create');
Route::get('/member-deposit/members', [PublicMemberDepositController::class, 'searchMembers'])->middleware('throttle:30,1')->name('public-deposits.members');
Route::post('/member-deposit', [PublicMemberDepositController::class, 'store'])->middleware('throttle:10,1')->name('public-deposits.store');
Route::get('/member-deposit/receipt/{token}', [PublicMemberDepositController::class, 'receipt'])->where('token', '[A-Za-z0-9]{64}')->name('public-deposits.receipt');
Route::get('/loan-payment', [PublicExternalLoanPaymentController::class, 'create'])->name('public-loan-payments.create');
Route::get('/loan-payment/search', [PublicExternalLoanPaymentController::class, 'search'])->middleware('throttle:12,1')->name('public-loan-payments.search');
Route::post('/loan-payment', [PublicExternalLoanPaymentController::class, 'store'])->middleware('throttle:5,1')->name('public-loan-payments.store');
Route::get('/loan-payment/receipt/{token}', [PublicExternalLoanPaymentController::class, 'receipt'])->where('token', '[A-Za-z0-9]{64}')->name('public-loan-payments.receipt');
Route::get('/loan-portal/login', [ExternalLoanPortalController::class, 'loginForm'])->name('external-loans.login');
Route::post('/loan-portal/login', [ExternalLoanPortalController::class, 'login'])->middleware('throttle:6,1')->name('external-loans.login.post');
Route::get('/loan-portal/{token}', fn () => redirect()->route('external-loans.login'))->where('token', '[A-Za-z0-9]{64}')->name('external-loans.legacy-link');
Route::middleware('auth.external-loan')->prefix('loan-portal')->name('external-loans.')->group(function () {
    Route::get('/', [ExternalLoanPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/transactions', [ExternalLoanPortalController::class, 'transactions'])->name('transactions');
    Route::get('/loans/{loan}/receipt', [ExternalLoanPortalController::class, 'loanReceipt'])->name('loan-receipt');
    Route::get('/profile', [ExternalLoanPortalController::class, 'profile'])->name('profile');
    Route::get('/profile/photo', [ExternalLoanPortalController::class, 'profilePhoto'])->name('profile-photo');
    Route::get('/profile/identity-document', [ExternalLoanPortalController::class, 'identityDocument'])->name('identity-document');
    Route::post('/profile', [ExternalLoanPortalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/password', [ExternalLoanPortalController::class, 'passwordForm'])->name('password');
    Route::post('/password', [ExternalLoanPortalController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [ExternalLoanPortalController::class, 'logout'])->name('logout');
    Route::post('/payments', [ExternalLoanPortalController::class, 'requestPayment'])->middleware('throttle:10,1')->name('payments');
    Route::get('/payments/{transaction}/receipt', [ExternalLoanPortalController::class, 'receipt'])->name('payment-receipt');
});

Route::get('member/lang/{lang}', function ($lang) {
    session(['lang' => $lang]);
    return back();
})->name('member.lang');

Route::get('member/theme/{theme}', function ($theme) {
    abort_unless(in_array($theme, ['light', 'dark'], true), 404);
    session(['theme' => $theme]);
    return back();
})->name('member.theme');


// ── Member Auth (Root) ──────────────────────────────────
Route::get('/',                 [MemberAuthController::class, 'showLogin'])->name('member.login');
Route::post('/member-login',    [MemberAuthController::class, 'login'])->name('member.login.post');
Route::post('/logout',          [MemberAuthController::class, 'logout'])->name('member.logout');
Route::get('/member-register',  [MemberAuthController::class, 'showRegister'])->name('member.register');
Route::post('/member-register', [MemberAuthController::class, 'register'])->name('member.register.post');
Route::get('/member/forgot-password',  [MemberAuthController::class, 'showForgotPassword'])->name('member.forgot-password');
Route::post('/member/forgot-password', [MemberAuthController::class, 'verifyPhone'])->name('member.forgot-password.verify');
Route::post('/member/reset-password',  [MemberAuthController::class, 'resetPassword'])->name('member.reset-password');


// ── Member Portal (Authenticated) ──────────────────────
Route::prefix('member')->name('member.')->middleware('auth.member')->group(function () {
    Route::get('dashboard',       [MemberPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('profile',         [MemberPortalController::class, 'profile'])->name('profile');
    Route::get('transactions',    [MemberPortalController::class, 'transactions'])->name('transactions');
    Route::get('transactions/{transaction}/receipt', [MemberPortalController::class, 'transactionReceipt'])->name('transactions.receipt');
    Route::get('loans',           [MemberPortalController::class, 'loans'])->name('loans');
    Route::get('loans/apply', [MemberPortalController::class, 'loanApplication'])->name('loans.apply');
    Route::post('loans/apply', [MemberPortalController::class, 'submitLoanApplication'])->name('loans.apply.submit');
    Route::get('loans/{loan}/receipt', [MemberPortalController::class, 'loanReceipt'])->name('loans.receipt');
    Route::get('notices',         [MemberPortalController::class, 'notices'])->name('notices');
    Route::get('change-password', [MemberPortalController::class, 'changePasswordForm'])->name('change-password');
    Route::post('change-password',[MemberPortalController::class, 'changePassword'])->name('change-password.post');

    Route::get('requests',          [MemberPortalController::class, 'requestPage'])->name('requests');
    Route::post('requests/deposit', [MemberPortalController::class, 'requestDeposit'])->name('requests.deposit');
    Route::post('requests/withdraw',[MemberPortalController::class, 'requestWithdraw'])->name('requests.withdraw');
    Route::match(['PUT', 'POST'], 'requests/{transaction}/update', [MemberPortalController::class, 'requestUpdate'])
        ->name('requests.update');


    Route::get('documents', [MemberPortalController::class, 'documents'])
        ->name('documents');
    Route::get('documents/{document}/preview', [MemberPortalController::class, 'previewDocument'])
        ->name('documents.preview');
    Route::get('documents/{document}/download', [MemberPortalController::class, 'downloadDocument'])
        ->name('documents.download');
});


// ── Admin Backend ───────────────────────────────────────
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'route.permission',   // <-- eituku add koro
])->prefix('backend')->name('backend.')->group(function () {

    // ✅ Admin logout (permission check theke exempt, middleware list dekho)
    Route::post('logout', [DashboardController::class, 'logout'])->name('logout');

    Route::resource('roles', RoleController::class)->except(['show']);

    Route::resource('users', UserController::class);
    Route::get('users/{user}/change-password',  [UserController::class, 'changePasswordForm'])->name('users.change-password');
    Route::patch('users/{user}/change-password', [UserController::class, 'changePassword'])->name('users.change-password.post');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('members/verify',   [MemberController::class, 'verify'])->name('members.verify');
    Route::get('members/search',   [MemberController::class, 'search'])->name('members.search');
    Route::get('members/next-id',  [MemberController::class, 'nextId'])->name('members.nextId');
    Route::get('members/{member}/admission-fee-status', [MemberController::class, 'admissionFeeStatus'])
        ->name('members.admissionFeeStatus');
    Route::resource('members', MemberController::class);
    Route::patch('members/{member}/toggle-status', [MemberController::class, 'toggleStatus'])
        ->name('members.toggle-status');
    Route::patch('members/{member}/update-password', [MemberController::class, 'updatePassword'])
        ->name('members.update-password');

    Route::controller(\App\Http\Controllers\backend\DocumentController::class)
        ->prefix('documents')
        ->name('documents.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{document}', 'show')->name('show');
            Route::get('/{document}/edit', 'edit')->name('edit');
            Route::put('/{document}', 'update')->name('update');
            Route::patch('/{document}/toggle', 'toggleActive')->name('toggle');
            Route::delete('/{document}', 'destroy')->name('destroy');
            Route::get('/{document}/download', 'download')->name('download');
            Route::get('/{document}/preview', 'preview')->name('preview');
        });


    Route::get('transactions/bkash',   [TransactionController::class, 'bkash'])->name('transactions.bkash');
    Route::get('transactions/nagad',   [TransactionController::class, 'nagad'])->name('transactions.nagad');
    Route::get('transactions/qr',      [TransactionController::class, 'qr'])->name('transactions.qr');
    Route::get('transactions/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    Route::get('transactions/requests', [TransactionController::class, 'memberRequests'])->name('transactions.requests');
    Route::patch('transactions/{transaction}/approve', [TransactionController::class, 'approveRequest'])->name('transactions.approve');
    Route::patch('transactions/{transaction}/reject',  [TransactionController::class, 'rejectRequest'])->name('transactions.reject');
    Route::resource('transactions', TransactionController::class);

    Route::prefix('profit-distributions')->name('profit-distributions.')->group(function () {
        Route::get('/',              [ProfitDistributionController::class, 'index'])->name('index');
        Route::get('create',         [ProfitDistributionController::class, 'create'])->name('create');
        Route::post('calculate',     [ProfitDistributionController::class, 'calculate'])->name('calculate');
        Route::post('approve',       [ProfitDistributionController::class, 'approve'])->name('approve');
        // ⚠️ member-summary অবশ্যই {profitDistribution} wildcard রুটের আগে থাকতে হবে,
        // নাহলে Laravel এটাকে একটা distribution ID ধরে খুঁজতে যাবে এবং 404 দেবে
        Route::get('member-summary', [ProfitDistributionController::class, 'memberSummary'])->name('member-summary');
        Route::get('{profitDistribution}', [ProfitDistributionController::class, 'show'])->name('show');
    });

    Route::get('loans/installments', [LoanController::class, 'installments'])->name('loans.installments');
    Route::get('loans/collect', [LoanController::class, 'collect'])->name('loans.collect');
    Route::get('loans/interest',     [LoanController::class, 'interest'])->name('loans.interest');
    Route::get('loans/calculate',    [LoanController::class, 'calculate'])->name('loans.calculate');
    Route::get('loans/due-list',     [LoanController::class, 'dueList'])->name('loans.due-list');
    Route::post('loans/pay',         [LoanController::class, 'pay'])->name('loans.pay');
    Route::get('loans/{loan}/identity-document', [LoanController::class, 'identityDocument'])->name('loans.identity-document');
    Route::get('loans/{loan}/identity-document-back', [LoanController::class, 'identityDocumentBack'])->name('loans.identity-document-back');
    Route::get('loans/{loan}/applicant-photo', [LoanController::class, 'applicantPhoto'])->name('loans.applicant-photo');
    Route::resource('loans', LoanController::class);
    Route::patch('loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
    Route::patch('loans/{loan}/reject',  [LoanController::class, 'reject'])->name('loans.reject');

    Route::resource('notices', NoticeController::class);
    Route::patch('notices/{notice}/toggle', [NoticeController::class, 'toggleActive'])
        ->name('notices.toggleActive');



    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('monthly',             [ReportController::class, 'monthly'])->name('monthly');
        Route::get('chart',               [ReportController::class, 'chart'])->name('chart');
        Route::get('export-pdf',          [ReportController::class, 'exportPdfPage'])->name('export.pdf.page');
        Route::get('export-pdf/download', [ReportController::class, 'exportPdf'])->name('export.pdf.download');
        Route::get('export-excel',        [ReportController::class, 'exportExcel'])->name('export.excel');
        Route::get('audit',               [ReportController::class, 'audit'])->name('audit');
    });

    Route::get('settings',  [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('backup',           [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup/create',   [BackupController::class, 'create'])->name('backup.create');
    Route::delete('backup/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');

    Route::resource('meetings', MeetingController::class);
    Route::resource('notifications', NotificationController::class);
});

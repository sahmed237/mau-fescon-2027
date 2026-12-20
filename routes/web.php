<?php

use App\Http\Controllers\Admin\AdminAbstractController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEmailTemplateController;
use App\Http\Controllers\Admin\AdminParticipantController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Participant\ParticipantAbstractController;
use App\Http\Controllers\Participant\ParticipantDashboardController;
use App\Http\Controllers\Participant\ParticipantPaymentController;
use App\Http\Controllers\Participant\ParticipantProfileController;
use App\Http\Controllers\ReceiptVerificationController;
use App\Http\Controllers\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Conference Landing Page & Public Receipt Verification
Route::view('/', 'welcome')->name('home');
Route::get('/verify-receipt/{reference}', [ReceiptVerificationController::class, 'show'])->name('receipt.verify');

// Payment Gateway Webhooks (CSRF-exempt)
Route::post('/webhooks/zainpay', [WebhookController::class, 'zainpay'])->name('webhooks.zainpay');
Route::post('/webhooks/paystack', [WebhookController::class, 'paystack'])->name('webhooks.paystack');

// Guest Participant Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/participant/login', fn () => redirect()->route('login'))->name('participant.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Separate Admin Login Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Email Verification
    Route::get('/email/verify', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Smart /dashboard redirect based on role
    Route::get('/dashboard', function (Request $request) {
        return $request->user()->canAccessAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('participant.dashboard');
    })->name('dashboard');

    // =========================================================================
    // PARTICIPANT PORTAL (/participant/*)
    // =========================================================================
    Route::prefix('participant')
        ->name('participant.')
        ->middleware(['verified', 'participant'])
        ->group(function () {
            Route::get('/', [ParticipantDashboardController::class, 'index'])->name('dashboard');

            // Abstracts
            Route::get('/abstracts', [ParticipantAbstractController::class, 'index'])->name('abstracts.index');
            Route::get('/abstracts/create', [ParticipantAbstractController::class, 'create'])->name('abstracts.create');
            Route::post('/abstracts', [ParticipantAbstractController::class, 'store'])->name('abstracts.store');
            Route::get('/abstracts/{abstract}/edit', [ParticipantAbstractController::class, 'edit'])->name('abstracts.edit');
            Route::put('/abstracts/{abstract}', [ParticipantAbstractController::class, 'update'])->name('abstracts.update');
            Route::get('/abstracts/{abstract}/download', [ParticipantAbstractController::class, 'download'])->name('abstracts.download');
            Route::get('/abstracts/{abstract}/history', [ParticipantAbstractController::class, 'history'])->name('abstracts.history');
            Route::get('/abstracts/{abstract}/logs/{log}/download', [ParticipantAbstractController::class, 'downloadVersion'])->name('abstracts.version-download');
            Route::get('/abstracts/{abstract}/pay', [ParticipantPaymentController::class, 'payForAbstract'])->name('abstracts.pay');

            // Payments & Receipts
            Route::get('/payments', [ParticipantPaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments/initiate', [ParticipantPaymentController::class, 'initiate'])->name('payments.initiate');
            Route::get('/payments/callback/paystack', [ParticipantPaymentController::class, 'paystackCallback'])->name('payments.callback.paystack');
            Route::get('/payments/callback/zainpay', [ParticipantPaymentController::class, 'zainpayCallback'])->name('payments.callback.zainpay');
            Route::post('/payments/{payment}/requery', [ParticipantPaymentController::class, 'requery'])->name('payments.requery');
            Route::get('/payments/{payment}/receipt', [ParticipantPaymentController::class, 'receipt'])->name('payments.receipt');

            // Profile & Password
            Route::get('/profile', [ParticipantProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ParticipantProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [ParticipantProfileController::class, 'updatePassword'])->name('profile.password');
        });

    // =========================================================================
    // ADMIN PANEL (/admin/*)
    // =========================================================================
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('permission:access_admin')
        ->group(function () {
            Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
            Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

            // Abstract Reviews
            Route::middleware('permission:review_abstracts')->group(function () {
                Route::get('/abstracts', [AdminAbstractController::class, 'index'])->name('abstracts.index');
                Route::get('/abstracts/{abstract}', [AdminAbstractController::class, 'show'])->name('abstracts.show');
                Route::post('/abstracts/{abstract}/review', [AdminAbstractController::class, 'review'])->name('abstracts.review');
                Route::get('/abstracts/{abstract}/download', [AdminAbstractController::class, 'download'])->name('abstracts.download');
                Route::get('/abstracts/{abstract}/logs/{log}/download', [AdminAbstractController::class, 'downloadVersion'])->name('abstracts.version-download');
            });

            // Payments
            Route::middleware('permission:manage_payments')->group(function () {
                Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
                Route::post('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
                Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'downloadProof'])->name('payments.proof');
            });

            // Admin & Staff Users + Separate Participants Page
            Route::middleware('permission:manage_users')->group(function () {
                Route::get('/participants', [AdminParticipantController::class, 'index'])->name('participants.index');
                Route::post('/participants', [AdminParticipantController::class, 'store'])->name('participants.store');
                Route::put('/participants/{participant}', [AdminParticipantController::class, 'update'])->name('participants.update');
                Route::delete('/participants/{participant}', [AdminParticipantController::class, 'destroy'])->name('participants.destroy');

                Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
                Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
                Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
                Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
            });

            // Roles & Permissions
            Route::middleware('permission:manage_roles')->group(function () {
                Route::get('/roles', [AdminRoleController::class, 'index'])->name('roles.index');
                Route::post('/roles', [AdminRoleController::class, 'store'])->name('roles.store');
                Route::put('/roles/{role}', [AdminRoleController::class, 'update'])->name('roles.update');
                Route::delete('/roles/{role}', [AdminRoleController::class, 'destroy'])->name('roles.destroy');
            });

            // Settings & Participant Categories (Theme, SMTP, Gateways, Fees)
            Route::middleware('permission:manage_settings')->group(function () {
                Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
                Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
                Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
                Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

                Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
                Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
                Route::post('/settings/test-email', [AdminSettingController::class, 'sendTestEmail'])->name('settings.test-email');
            });

            // Email Templates
            Route::middleware('permission:manage_email_templates')->group(function () {
                Route::get('/email-templates', [AdminEmailTemplateController::class, 'index'])->name('email-templates.index');
                Route::get('/email-templates/{emailTemplate}/edit', [AdminEmailTemplateController::class, 'edit'])->name('email-templates.edit');
                Route::put('/email-templates/{emailTemplate}', [AdminEmailTemplateController::class, 'update'])->name('email-templates.update');
            });
        });
});

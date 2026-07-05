<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\CompoundController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ApplianceController;
use App\Http\Controllers\VehicleController;

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// 2FA Challenge Routes (no auth required, guarded by session)
Route::get('/two-factor-challenge', [TwoFactorController::class, 'showChallenge'])
    ->name('two-factor.challenge');
Route::post('/two-factor-challenge', [TwoFactorController::class, 'verify'])
    ->name('two-factor.verify');

// Dashboard - Role-based
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// About Page
Route::get('/about', function () {
    return view('about');
})->middleware(['auth', 'verified'])->name('about');

// News & Announcements
Route::get('/news', [AnnouncementController::class, 'index'])->middleware(['auth', 'verified'])->name('news');
Route::get('/news/create', [AnnouncementController::class, 'create'])->middleware(['auth', 'verified'])->name('announcements.create');
Route::post('/news', [AnnouncementController::class, 'store'])->middleware(['auth', 'verified'])->name('announcements.store');
Route::get('/news/{announcement}/edit', [AnnouncementController::class, 'edit'])->middleware(['auth', 'verified'])->name('announcements.edit');
Route::post('/news/{announcement}', [AnnouncementController::class, 'update'])->middleware(['auth', 'verified'])->name('announcements.update');
Route::delete('/news/{announcement}', [AnnouncementController::class, 'destroy'])->middleware(['auth', 'verified'])->name('announcements.destroy');

// Audit Logs
Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware(['auth', 'verified'])->name('audit.index');

Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    // 2FA Setup Routes
    Route::get('/profile/two-factor', [TwoFactorController::class, 'showSetup'])->name('two-factor.setup');
    Route::post('/profile/two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('/profile/two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');

    // Bulk Delete Routes (HEPA only)
    Route::post('/complaints/bulk-destroy', [ComplaintController::class, 'bulkDestroy'])->name('complaints.bulk-destroy');
    Route::post('/compounds/bulk-destroy', [CompoundController::class, 'bulkDestroy'])->name('compounds.bulk-destroy');
    Route::post('/payments/bulk-destroy', [PaymentController::class, 'bulkDestroy'])->name('payments.bulk-destroy');

    // Session Management Routes
    Route::delete('/profile/sessions', [SessionController::class, 'destroy'])->name('sessions.destroy');
    Route::delete('/profile/sessions/{sessionId}', [SessionController::class, 'destroySingle'])->name('sessions.destroy-single');

    Route::resource('complaints', ComplaintController::class);
    Route::get('/complaints/{complaint}/pdf', [ComplaintController::class, 'downloadPdf'])->name('complaints.pdf');

    // Compounds Routes
    Route::resource('compounds', CompoundController::class);

    // Payments Routes
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

    // Appliances Routes
    Route::resource('appliances', ApplianceController::class)->only(['index', 'store']);
    Route::post('/appliances/{appliance}/status', [ApplianceController::class, 'updateStatus'])->name('appliances.status');

    // Vehicles Routes
    Route::resource('vehicles', VehicleController::class)->only(['index', 'store']);
    Route::post('/vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.status');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/students', [UserManagementController::class, 'students'])->name('students');
        Route::get('/wardens', [UserManagementController::class, 'wardens'])->name('wardens');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/unblock', [UserManagementController::class, 'unblock'])->name('users.unblock');
    });


});

require __DIR__ . '/auth.php';
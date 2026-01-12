<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\AdminWithdrawalController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('loan-check', [App\Http\Controllers\PublicController::class, 'loanCheck'])->name('public.loan.check');
    Route::get('register-member', [App\Http\Controllers\PublicController::class, 'registerForm'])->name('public.register');
    Route::post('register-member', [App\Http\Controllers\PublicController::class, 'registerStore'])->name('public.register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('savings', SavingController::class);
    Route::resource('loans', LoanController::class);
    Route::post('loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
    Route::post('loans/{loan}/disburse', [LoanController::class, 'disburse'])->name('loans.disburse');
    Route::post('installments/{installment}/pay', [LoanController::class, 'payInstallment'])->name('installments.pay');
    Route::post('installments/{installment}/cancel-pay', [LoanController::class, 'cancelInstallmentPayment'])->name('installments.cancel');
    Route::post('installments/{installment}/mitigate', [LoanController::class, 'mitigate'])->name('installments.mitigate');
    Route::post('loans/{loan}/withdraw-mandatory', [LoanController::class, 'withdrawMandatory'])->name('loans.withdraw-mandatory');

    Route::get('withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');
    Route::post('withdrawals/{withdrawalRequest}/cancel', [WithdrawalController::class, 'cancel'])->name('withdrawals.cancel');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        // Withdrawals
        Route::get('withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::post('withdrawals/{withdrawalRequest}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
        Route::post('withdrawals/{withdrawalRequest}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');
        Route::post('withdrawals/{withdrawalRequest}/revoke', [AdminWithdrawalController::class, 'revoke'])->name('withdrawals.revoke');

        // Registration Approval
        Route::get('registrations', [App\Http\Controllers\AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::post('registrations/{user}/approve', [App\Http\Controllers\AdminRegistrationController::class, 'approve'])->name('registrations.approve');
        Route::delete('registrations/{user}', [App\Http\Controllers\AdminRegistrationController::class, 'reject'])->name('registrations.reject');
        Route::get('registrations/ktp/{user}', [App\Http\Controllers\AdminRegistrationController::class, 'showKtp'])->name('registrations.ktp');
    });

    Route::get('settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

    Route::prefix('admin/system')->name('admin.system.')->group(function () {
        Route::get('backup', [\App\Http\Controllers\BackupController::class, 'index'])->name('backup.index');
        Route::post('backup', [\App\Http\Controllers\BackupController::class, 'store'])->name('backup.store');
        Route::post('restore', [\App\Http\Controllers\BackupController::class, 'restore'])->name('backup.restore');

        Route::get('smtp', [\App\Http\Controllers\SystemSettingController::class, 'smtp'])->name('smtp.index');
        Route::post('smtp', [\App\Http\Controllers\SystemSettingController::class, 'updateSmtp'])->name('smtp.update');

        Route::get('whatsapp', [\App\Http\Controllers\SystemSettingController::class, 'whatsapp'])->name('whatsapp.index');
        Route::post('whatsapp', [\App\Http\Controllers\SystemSettingController::class, 'updateWhatsapp'])->name('whatsapp.update');

        // GitHub Updates
        Route::get('updates', [\App\Http\Controllers\SystemUpdateController::class, 'index'])->name('updates.index');
        Route::post('updates/settings', [\App\Http\Controllers\SystemUpdateController::class, 'updateSettings'])->name('updates.settings');
        Route::get('updates/check', [\App\Http\Controllers\SystemUpdateController::class, 'check'])->name('updates.check');
        Route::post('updates/pull', [\App\Http\Controllers\SystemUpdateController::class, 'pull'])->name('updates.pull');
        Route::post('updates/icon', [\App\Http\Controllers\SystemUpdateController::class, 'uploadIcon'])->name('updates.icon');
        Route::post('/updates/link-storage', [\App\Http\Controllers\SystemUpdateController::class, 'linkStorage'])->name('updates.link-storage');
    });

    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::prefix('financial')->name('financial.')->group(function () {
        Route::get('capitals', [\App\Http\Controllers\CapitalController::class, 'index'])->name('capitals.index');
        Route::post('capitals', [\App\Http\Controllers\CapitalController::class, 'store'])->name('capitals.store');
        Route::delete('capitals/{capital}', [\App\Http\Controllers\CapitalController::class, 'destroy'])->name('capitals.destroy');

        Route::get('profits', [\App\Http\Controllers\ProfitController::class, 'index'])->name('profits.index');

        Route::get('expenses', [\App\Http\Controllers\OperationalExpenseController::class, 'index'])->name('expenses.index');
        Route::post('expenses', [\App\Http\Controllers\OperationalExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('expenses/{expense}', [\App\Http\Controllers\OperationalExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::post('expense-types', [\App\Http\Controllers\OperationalExpenseController::class, 'storeType'])->name('expenses.store-type');
        Route::delete('expense-types/{type}', [\App\Http\Controllers\OperationalExpenseController::class, 'destroyType'])->name('expenses.destroy-type');
    });
});

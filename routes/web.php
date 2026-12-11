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

// TEMPORARY FIX ROUTE
Route::get('/fix-db', function () {
    try {
        $log = [];
        
        // Ensure 'amount'
        if (!Illuminate\Support\Facades\Schema::hasColumn('capitals', 'amount')) {
            Illuminate\Support\Facades\Schema::table('capitals', function ($table) {
                $table->decimal('amount', 15, 2)->default(0);
            });
            $log[] = "Added 'amount' column.";
        }

        // Ensure 'source'
        if (!Illuminate\Support\Facades\Schema::hasColumn('capitals', 'source')) {
            Illuminate\Support\Facades\Schema::table('capitals', function ($table) {
                $table->string('source')->default('Unknown');
            });
            $log[] = "Added 'source' column.";
        }

        // Ensure 'date'
        if (!Illuminate\Support\Facades\Schema::hasColumn('capitals', 'date')) {
            Illuminate\Support\Facades\Schema::table('capitals', function ($table) {
                $table->date('date')->nullable();
            });
            $log[] = "Added 'date' column.";
            
            // Populate date
            Illuminate\Support\Facades\DB::statement('UPDATE capitals SET date = DATE(created_at) WHERE date IS NULL');
            $log[] = "Populated 'date' column from created_at.";
        }

        // Ensure 'description'
        if (!Illuminate\Support\Facades\Schema::hasColumn('capitals', 'description')) {
            Illuminate\Support\Facades\Schema::table('capitals', function ($table) {
                $table->text('description')->nullable();
            });
            $log[] = "Added 'description' column.";
        }
        
        if (empty($log)) {
            return "Database check complete. All columns already exist. You are good to go!";
        }

        return "Database fixed successfully! Changes: <br>" . implode("<br>", $log);

    } catch (\Exception $e) {
        return "Error fixing database: " . $e->getMessage();
    }
});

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
    Route::post('loans/{loan}/cancel-disbursement', [LoanController::class, 'cancelDisbursement'])->name('loans.cancel-disbursement');
    Route::post('loans/{loan}/cancel-approval', [LoanController::class, 'cancelApproval'])->name('loans.cancel-approval');
    Route::post('installments/{installment}/pay', [LoanController::class, 'payInstallment'])->name('installments.pay');
    Route::post('installments/{installment}/cancel-pay', [LoanController::class, 'cancelInstallmentPayment'])->name('installments.cancel');
    Route::post('installments/{installment}/mitigate', [LoanController::class, 'mitigate'])->name('installments.mitigate');
    Route::post('loans/{loan}/withdraw-mandatory', [LoanController::class, 'withdrawMandatory'])->name('loans.withdraw-mandatory');
    Route::post('loans/{loan}/cancel', [LoanController::class, 'cancel'])->name('loans.cancel');
    Route::post('loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
    Route::get('loans-export', [LoanController::class, 'exportActiveLoans'])->name('loans.export');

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
    
        // Management
        Route::group(['prefix' => 'management', 'as' => 'management.'], function () {
            Route::resource('capitals', \App\Http\Controllers\CapitalController::class)->except(['create', 'show', 'edit']);
            Route::resource('profits', \App\Http\Controllers\ProfitController::class)->except(['create', 'show', 'edit']);
            Route::resource('operationals', \App\Http\Controllers\OperationalController::class)->except(['create', 'show', 'edit']);
            Route::resource('loan-schemes', \App\Http\Controllers\LoanSchemeController::class)->except(['create', 'show', 'edit']);
            Route::get('savings', [\App\Http\Controllers\AdminSavingController::class, 'index'])->name('savings.index');
        });

        // Reports
        Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/print', [\App\Http\Controllers\ReportController::class, 'print'])->name('reports.print');
    });

    Route::get('settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

    Route::prefix('admin/system')->name('admin.system.')->group(function () {
        Route::get('backup', [\App\Http\Controllers\BackupController::class, 'index'])->name('backup.index');
        Route::post('backup', [\App\Http\Controllers\BackupController::class, 'store'])->name('backup.store');
        Route::post('restore', [\App\Http\Controllers\BackupController::class, 'restore'])->name('backup.restore');
        Route::post('backup/reset', [\App\Http\Controllers\BackupController::class, 'reset'])->name('backup.reset');

        Route::get('general', [\App\Http\Controllers\SystemSettingController::class, 'general'])->name('general.index');
        Route::post('general', [\App\Http\Controllers\SystemSettingController::class, 'updateGeneral'])->name('general.update');

        Route::get('smtp', [\App\Http\Controllers\SystemSettingController::class, 'smtp'])->name('smtp.index');
        Route::post('smtp', [\App\Http\Controllers\SystemSettingController::class, 'updateSmtp'])->name('smtp.update');
        Route::post('smtp/test', [\App\Http\Controllers\SystemSettingController::class, 'testEmail'])->name('smtp.test');

        Route::get('whatsapp', [\App\Http\Controllers\SystemSettingController::class, 'whatsapp'])->name('whatsapp.index');
        Route::post('whatsapp', [\App\Http\Controllers\SystemSettingController::class, 'updateWhatsapp'])->name('whatsapp.update');
        Route::post('whatsapp/test', [\App\Http\Controllers\SystemSettingController::class, 'testWhatsapp'])->name('whatsapp.test');
        Route::get('whatsapp/status', [\App\Http\Controllers\SystemSettingController::class, 'whatsappStatus'])->name('whatsapp.status');


        // GitHub Updates
        Route::get('updates', [\App\Http\Controllers\SystemUpdateController::class, 'index'])->name('updates.index');
        Route::post('updates/settings', [\App\Http\Controllers\SystemUpdateController::class, 'updateSettings'])->name('updates.settings');
        Route::get('updates/check', [\App\Http\Controllers\SystemUpdateController::class, 'check'])->name('updates.check');
        Route::post('updates/pull', [\App\Http\Controllers\SystemUpdateController::class, 'pull'])->name('updates.pull');
        Route::post('updates/migrate', [\App\Http\Controllers\SystemUpdateController::class, 'migrate'])->name('updates.migrate');
        Route::post('updates/icon', [\App\Http\Controllers\SystemUpdateController::class, 'uploadIcon'])->name('updates.icon');
        Route::post('/updates/link-storage', [\App\Http\Controllers\SystemUpdateController::class, 'linkStorage'])->name('updates.link-storage');
    });

    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

});

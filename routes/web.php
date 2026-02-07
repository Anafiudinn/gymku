<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\FinanceReportController;
use App\Http\Controllers\Admin\DailyTransactionController;
use App\Http\Controllers\Admin\MembershipPackageController;
use App\Http\Controllers\Admin\MemberTransactionController;
use App\Http\Controllers\Admin\OnlineTransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

        // Instructor CRUD
        Route::resource('instructors', InstructorController::class);

        // Member
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');

        // Transactions
        Route::get('transactions', [MemberTransactionController::class, 'index'])
            ->name('transactions.member.index');
        Route::get('transactions/member', [MemberTransactionController::class, 'create'])
            ->name('transactions.member.create');
        Route::post('transactions/member', [MemberTransactionController::class, 'store'])
            ->name('transactions.member.store');
        // Edit: Menampilkan halaman form edit
        Route::get('transactions/member/{transaction}/edit', [MemberTransactionController::class, 'edit'])
            ->name('transactions.member.edit');

        // Update: Proses simpan perubahan status/metode bayar
        Route::put('transactions/member/{transaction}', [MemberTransactionController::class, 'update'])
            ->name('transactions.member.update');



        Route::get('transactions/daily', [DailyTransactionController::class, 'create'])
            ->name('transactions.daily.create');
        Route::post('transactions/daily', [DailyTransactionController::class, 'store'])
            ->name('transactions.daily.store');

        Route::get('transactions/online', [OnlineTransactionController::class, 'index'])
            ->name('transactions.online.index');
        Route::post('transactions/online/{transaction}/approve', [OnlineTransactionController::class, 'approve'])
            ->name('transactions.online.approve');
        Route::post('transactions/online/{transaction}/reject', [OnlineTransactionController::class, 'reject'])
            ->name('transactions.online.reject');

        // =======================
        // Paket Management
        // =======================
        Route::resource(
            'membership-packages',
            MembershipPackageController::class
        )->names('membership-packages');

        Route::resource(
            'pt-packages',
            \App\Http\Controllers\Admin\PtPackageController::class
        )->names('pt-packages');


        // Quick Visit index and create
        Route::get('visits', [\App\Http\Controllers\Admin\VisitController::class, 'index'])
            ->name('visits.index');
        Route::get('visits/create', [\App\Http\Controllers\Admin\VisitController::class, 'create'])
            ->name('visits.create');
        Route::post('visits', [\App\Http\Controllers\Admin\VisitController::class, 'store'])
            ->name('visits.store');
        Route::delete('visits/{visit}', [\App\Http\Controllers\Admin\VisitController::class, 'destroy'])
            ->name('visits.destroy');

        // PT Sessions
        Route::get('pt_sessions', [\App\Http\Controllers\Admin\PtSessionController::class, 'index'])
            ->name('pt_sessions.index');
        Route::get('pt_sessions/create', [\App\Http\Controllers\Admin\PtSessionController::class, 'create'])
            ->name('pt_sessions.create');
        Route::post('pt_sessions', [\App\Http\Controllers\Admin\PtSessionController::class, 'store'])
            ->name('pt_sessions.store');

        Route::get(
            'reports/finance',
            [FinanceReportController::class, 'index']
        )->name('reports.finance');
    });




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

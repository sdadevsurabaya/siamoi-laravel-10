<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('auth.login');
// });

// Login
// show login page
Route::get('/', [AuthController::class, 'showLogin'])->name('auth.show');
// handle login submit
Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');

// Registration
Route::match(['get', 'post'], 'auth/registration', [AuthController::class, 'registration']);

// Verify & Forgot/Reset/Change
Route::get('auth/verify', [AuthController::class, 'verify']);
Route::match(['get', 'post'], 'auth/forgotPassword', [AuthController::class, 'forgotPassword']);
Route::get('auth/resetPassword', [AuthController::class, 'resetPassword']);
Route::match(['get', 'post'], 'auth/changePassword', [AuthController::class, 'changePassword']);

// Blocked & Logout
Route::get('auth/blocked', [AuthController::class, 'blocked'])->name('auth.blocked');
Route::any('auth/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'menu.access:segment'])->group(function () {
    // semua route di dalam grup ini akan dicek aksesnya berdasarkan segment(1)
    Route::prefix('admin')->controller(AdminController::class)->group(function () {
        // Dashboard
        Route::get('/', 'index')->name('admin.index');
        // Route::get('/transaksi/aset', [TransaksiController::class, 'aset'])->name('transaksi.aset');
        // Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
        // Route::get('/trademark/merek_trademark', [TrademarkController::class, 'merek'])->name('trademark.merek_trademark');
        // Route::get('/trademark/homefront', [TrademarkController::class, 'homefront'])->name('trademark.homefront');
        // Route::get('/user', [UserController::class, 'index'])->name('user.index');
        // Role
        Route::match(['get', 'post'], '/role', 'role')->name('admin.role');
        Route::get('/roleaccess/{role_id}', 'roleaccess')->name('admin.roleaccess');
        Route::post('/changesaccess', 'changesaccess')->name('admin.changeAccess');
        Route::post('/roleUpdate', 'roleUpdate')->name('admin.roleUpdate');
        Route::post('/roleDelete', 'roleDelete')->name('admin.roleDelete');

        // Schedule & Asuransi (AJAX datatables + modal form)
        Route::get('/schedule', 'schedule')->name('admin.schedule');

        Route::post('/ajax_list_schedule', 'ajax_list_schedule');
        Route::post('/ajax_insert_formschedule', 'ajax_insert_formschedule');
        // CI pakai POST untuk delete — kita samakan:
        Route::post('/ajax_delete_schedule/{id}', 'ajax_delete_schedule');

        Route::post('/ajax_list_asuransi', 'ajax_list_asuransi');
        Route::post('/ajax_insert_formasuransi', 'ajax_insert_formasuransi');
        Route::get('/ajax_edit_asuransi_status/{id}', 'ajax_edit_asuransi_status');
        Route::post('/ajax_update_asuransistatusPelAsu', 'ajax_update_asuransistatusPelAsu');
    });
    // dst...
});

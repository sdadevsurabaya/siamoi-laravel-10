<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterAsetController;
use App\Http\Controllers\MasterCompanyController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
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
Route::redirect('/', '/auth');
Route::get('/auth', [AuthController::class, 'showLogin'])->name('login');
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
        // Role
        Route::match(['get', 'post'], '/role', 'role')->name('admin.role');
        Route::get('/roleaccess/{role_id}', 'roleaccess')->name('admin.roleaccess');
        Route::post('/changesaccess', 'changesaccess')->name('admin.changeAccess');
        Route::post('/roleUpdate', 'roleUpdate')->name('admin.roleUpdate');
        Route::post('/roleDelete', 'roleDelete')->name('admin.roleDelete');

        // Schedule & Asuransi (AJAX datatables + modal form)
        Route::get('/schedule', 'schedule')->name('admin.schedule');

    });

    Route::prefix('user')->controller(UserController::class)->group(function () {
        // Dashboard
        Route::get('/', 'index')->name('user.index');
        Route::post('/update-profile', 'updateProfile')->name('user.updateProfile');
        Route::match(['get', 'post'], '/changepassword', 'changePassword')->name('user.changePassword');
        Route::get('/manageuser', 'manageUser')->name('user.manage');
    });

    Route::prefix('menu')->controller(MenuController::class)->group(function () {
        // Menu
        Route::get('/', 'index')->name('menu.index');
        Route::post('/store', 'store')->name('menu.store');
        Route::post('/update', 'menuUpdate')->name('menu.update');
        Route::post('/delete', 'menuDelete')->name('menu.delete');

        // Submenu
        Route::get('/submenu', 'submenu')->name('menu.submenu');
        Route::post('/submenu/store', 'subMenuStore')->name('submenu.store');
        Route::post('/submenu/update', 'subMenuUpdate')->name('submenu.update');
        Route::post('/submenu/delete', 'subMenuDelete')->name('submenu.delete');
    });

    Route::prefix('master')->name('master.')->group(function () {
        // COMPANY (page)
        Route::get('/company', [MasterCompanyController::class, 'company'])->name('company');

        // Halaman list (nama view tetap)
        Route::get('data_aset', [MasterAsetController::class, 'data_aset_view'])
            ->name('data_aset_view');

        // Halaman tambah aset (stub)
        Route::get('page_insert_aset', [MasterAsetController::class, 'page_insert_aset'])
            ->name('page_insert_aset');

        // Halaman Audit by Location (stub)
        Route::get('page_insert_audit_by_location', [MasterAsetController::class, 'page_insert_audit_by_location'])
            ->name('page_insert_audit_by_location');

        // Import Excel (POST upload)
        Route::post('import', [MasterAsetController::class, 'import'])
            ->name('import');

        // Export Excel/PDF
        Route::get('export_data_aset', [MasterAsetController::class, 'export_data_aset'])
            ->name('export_data_aset');

        Route::get('export_pdf_data_aset', [MasterAsetController::class, 'export_pdf_data_aset'])
            ->name('export_pdf_data_aset');

        // (opsional) placeholder agar tombol tidak 404 sampai controller siap
        Route::get('aset/{id}', fn($id) => abort_unless(is_numeric($id), 404))
            ->name('aset.show');
        Route::get('aset/{id}/edit', fn($id) => abort_unless(is_numeric($id), 404))
            ->name('aset.edit');
    });

});

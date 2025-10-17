<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MasterAsetController;
use App\Http\Controllers\MasterCompanyController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('admin')->controller(AdminController::class)->group(function () {
    Route::post('/ajax_list_schedule', 'ajax_list_schedule');
    Route::post('/ajax_insert_formschedule', 'ajax_insert_formschedule');
    // CI pakai POST untuk delete — kita samakan:
    Route::post('/ajax_delete_schedule/{id}', 'ajax_delete_schedule');
    Route::post('/ajax_list_asuransi', 'ajax_list_asuransi');
    Route::post('/ajax_insert_formasuransi', 'ajax_insert_formasuransi');
    Route::get('/ajax_edit_asuransi_status/{id}', 'ajax_edit_asuransi_status');
    Route::post('/ajax_update_asuransistatusPelAsu', 'ajax_update_asuransistatusPelAsu');

});

// AJAX DataTables
Route::prefix('user')->controller(UserController::class)->group(function () {
    Route::post('/ajax/list', 'ajaxListUser');
    Route::post('/ajax/add', 'ajaxAddUser');
    Route::get('/ajax/edit/{id}', 'ajaxEditUser');
    Route::post('/ajax/update', 'ajaxUpdateUser');
    Route::delete('/ajax/delete/{id}', 'ajaxDeleteUser');
});

Route::prefix('master')->name('api.master.')->group(function () {
    /* =========================
     * COMPANY (ajax / select2)
     * ========================= */
    Route::post('/gets-id-company', [MasterCompanyController::class, 'gets_id_company'])->name('gets_id_company');
    Route::post('/audit-gets-id-company', [MasterCompanyController::class, 'audit_gets_id_company'])->name('audit_gets_id_company');

    Route::post('/ajax-list-company', [MasterCompanyController::class, 'ajax_list_company'])->name('ajax_list_company');
    Route::post('/ajax-add-company', [MasterCompanyController::class, 'ajax_add_company'])->name('ajax_add_company');
    Route::get('/ajax-edit-company/{id}', [MasterCompanyController::class, 'ajax_edit_company'])->name('ajax_edit_company');
    Route::post('/ajax-update-company', [MasterCompanyController::class, 'ajax_update_company'])->name('ajax_update_company');
    Route::delete('/ajax-delete-company/{id}', [MasterCompanyController::class, 'ajax_delete_company'])->name('ajax_delete_company');

    /* =========================
     * DATA ASET (CRUD + modul)
     * ========================= */
    // List & CRUD Data Aset
    Route::post('/ajax-list-data-aset', [MasterAsetController::class, 'ajax_list_data_aset'])->name('ajax_list_data_aset');
    Route::delete('/ajax-delete-data-aset/{id}', [MasterAsetController::class, 'ajax_delete_data_aset'])->name('ajax_delete_data_aset');
    Route::post('/ajax-add-data-aset', [MasterAsetController::class, 'ajax_add_data_aset'])->name('ajax_add_data_aset');
    Route::post('/get-last-index', [MasterAsetController::class, 'get_last_index'])->name('get_last_index');

    // Mutasi
    Route::get('/ajax-add-mutasi-id/{id}', [MasterAsetController::class, 'ajax_add_mutasi_id'])->name('ajax_add_mutasi_id');
    Route::post('/ajax-insert-mutasi-byid', [MasterAsetController::class, 'ajax_insert_Mutasi_byid'])->name('ajax_insert_mutasi_byid');
    Route::post('/xajax-insert-mutasi-byid', [MasterAsetController::class, 'xajax_insert_Mutasi_byid'])->name('xajax_insert_Mutasi_byid');

    // Audit
    Route::get('/ajax-audit-asetnumber-select2', [MasterAsetController::class, 'ajax_audit_asetnumber_select2js'])->name('ajax_audit_asetnumber_select2js');
    Route::get('/ajax-add-audit-id/{id}', [MasterAsetController::class, 'ajax_add_audit_id'])->name('ajax_add_audit_id');
    Route::post('/ajax-insert-audit-byid', [MasterAsetController::class, 'ajax_insert_audit_byid'])->name('ajax_insert_audit_byid');
    Route::post('/ajax-add-audit', [MasterAsetController::class, 'ajax_add_audit'])->name('ajax_add_audit');
    Route::post('/audit-gets-data-by-location/{id}', [MasterAsetController::class, 'audit_gets_data_by_location'])->name('audit_gets_data_by_location');

    // Update form general
    Route::post('/ajax-update-formgeneral', [MasterAsetController::class, 'ajax_update_formgeneral'])->name('ajax_update_formgeneral');

    // Services
    Route::post('/ajax-list-services/{id}', [MasterAsetController::class, 'ajax_list_services'])->name('ajax_list_services');
    Route::get('/ajax-edit-services-status/{id}', [MasterAsetController::class, 'ajax_edit_services_status'])->name('ajax_edit_services_status');
    Route::post('/ajax-update-servicesstatus', [MasterAsetController::class, 'ajax_update_servicesstatus'])->name('ajax_update_servicesstatus');
    Route::post('/ajax-update-servicesstatusPel', [MasterAsetController::class, 'ajax_update_servicesstatusPel'])->name('ajax_update_servicesstatuspel');
    Route::post('/ajax-detailServices', [MasterAsetController::class, 'ajax_detailServices'])->name('ajax_detailServices');
    Route::post('/ajax-update-imgservices', [MasterAsetController::class, 'ajax_update_imgservices'])->name('ajax_update_imgservices');
    Route::post('/ajax-add-formservices', [MasterAsetController::class, 'ajax_add_formservices'])->name('ajax_add_formservices');

    // Finance
    Route::post('/ajax-list-finance/{id}', [MasterAsetController::class, 'ajax_list_finance'])->name('ajax_list_finance');
    Route::post('/ajax-detailFinance', [MasterAsetController::class, 'ajax_detailFinance'])->name('ajax_detailFinance');
    Route::post('/ajax-add-formfinance', [MasterAsetController::class, 'ajax_add_formfinance'])->name('ajax_add_formfinance');

    // Notes
    Route::post('/ajax-list-notes/{id}', [MasterAsetController::class, 'ajax_list_notes'])->name('ajax_list_notes');
    Route::post('/ajax-insert-formnotes', [MasterAsetController::class, 'ajax_insert_formnotes'])->name('ajax_insert_formnotes');

    // Attachments
    Route::post('/ajax-list-attachments/{id}', [MasterAsetController::class, 'ajax_list_attachments'])->name('ajax_list_attachments');
    Route::post('/ajax-uploadAsetAttachments', [MasterAsetController::class, 'ajax_uploadAsetAttachments'])->name('ajax_uploadAsetAttachments');

    // Schedule
    Route::post('/ajax-list-schedule/{id}', [MasterAsetController::class, 'ajax_list_schedule'])->name('ajax_list_schedule');
    Route::post('/ajax-insert-formschedule', [MasterAsetController::class, 'ajax_insert_formschedule'])->name('ajax_insert_formschedule');
    Route::delete('/ajax-delete-schedule/{id}', [MasterAsetController::class, 'ajax_delete_schedule'])->name('ajax_delete_schedule');

    // Asuransi
    Route::post('/ajax-list-asuransi/{id}', [MasterAsetController::class, 'ajax_list_asuransi'])->name('ajax_list_asuransi');
    Route::post('/ajax-insert-formasuransi', [MasterAsetController::class, 'ajax_insert_formasuransi'])->name('ajax_insert_formasuransi');
    Route::get('/ajax-edit-asuransi-status/{id}', [MasterAsetController::class, 'ajax_edit_asuransi_status'])->name('ajax_edit_asuransi_status');
    Route::post('/ajax-update-asuransistatusPelAsu', [MasterAsetController::class, 'ajax_update_asuransistatusPelAsu'])->name('ajax_update_asuransistatuspelAsu');

    // Parts
    Route::post('/ajax-list-parts/{id}', [MasterAsetController::class, 'ajax_list_parts'])->name('ajax_list_parts');
    Route::post('/ajax-insert-formparts', [MasterAsetController::class, 'ajax_insert_formparts'])->name('ajax_insert_formparts');
});

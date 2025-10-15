// routes/api.php (tambahkan ke project kamu)
use App\Http\Controllers\{
    AuthController, UserController, AdminController, MenuController,
    MasterController, TransaksiController, ReportController, SewaController,
    AuditController, TrademarkController
};

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/password', [AuthController::class, 'changePassword'])->middleware('auth');

Route::apiResource('users', UserController::class);

Route::get('/admin/roles', [AdminController::class, 'roles']);
Route::put('/admin/roles/{role}', [AdminController::class, 'updateRole']);
Route::delete('/admin/roles/{role}', [AdminController::class, 'destroyRole']);
Route::get('/admin/roles/{role}/access', [AdminController::class, 'roleAccess']);
Route::post('/admin/roles/{role}/access', [AdminController::class, 'grantAccess']);
Route::delete('/admin/roles/{role}/access/{menu}', [AdminController::class, 'revokeAccess']);
Route::get('/admin/schedules', [AdminController::class, 'listSchedules']);
Route::post('/admin/schedules', [AdminController::class, 'storeSchedule']);
Route::delete('/admin/schedules/{schedule}', [AdminController::class, 'destroySchedule']);
Route::get('/admin/asuransi', [AdminController::class, 'listAsuransi']);
Route::post('/admin/asuransi', [AdminController::class, 'storeAsuransi']);
Route::put('/admin/asuransi/{asuransi}', [AdminController::class, 'updateAsuransi']);

Route::get('/menus', [MenuController::class, 'index']);
Route::post('/menus', [MenuController::class, 'store']);
Route::put('/menus/{menu}', [MenuController::class, 'update']);
Route::delete('/menus/{menu}', [MenuController::class, 'destroy']);
Route::post('/menus/{menu}/submenus', [MenuController::class, 'storeSubmenu']);
Route::put('/submenus/{submenu}', [MenuController::class, 'updateSubmenu']);
Route::delete('/submenus/{submenu}', [MenuController::class, 'destroySubmenu']);

Route::get('/masters/lokasi', [MasterController::class, 'listLokasi']);
Route::post('/masters/lokasi', [MasterController::class, 'storeLokasi']);
Route::put('/masters/lokasi/{lokasi}', [MasterController::class, 'updateLokasi']);
Route::delete('/masters/lokasi/{lokasi}', [MasterController::class, 'destroyLokasi']);
Route::get('/masters/vendor', [MasterController::class, 'listVendor']);
Route::post('/masters/vendor', [MasterController::class, 'storeVendor']);
Route::put('/masters/vendor/{vendor}', [MasterController::class, 'updateVendor']);
Route::delete('/masters/vendor/{vendor}', [MasterController::class, 'destroyVendor']);
Route::get('/masters/merek', [MasterController::class, 'listMerek']);
Route::get('/masters/status', [MasterController::class, 'listStatus']);

Route::get('/aset', [MasterController::class, 'listAset']);
Route::post('/aset', [MasterController::class, 'storeAset']);
Route::get('/aset/{asset}', [MasterController::class, 'showAset']);
Route::put('/aset/{asset}', [MasterController::class, 'updateAset']);
Route::delete('/aset/{asset}', [MasterController::class, 'destroyAset']);
Route::post('/aset/{asset}/attachments', [MasterController::class, 'uploadAsetAttachment']);
Route::delete('/aset/attachments/{attachment}', [MasterController::class, 'destroyAsetAttachment']);

Route::get('/services', [TransaksiController::class, 'listServices']);
Route::post('/services', [TransaksiController::class, 'storeService']);
Route::put('/services/{service}', [TransaksiController::class, 'updateService']);
Route::delete('/services/{service}', [TransaksiController::class, 'destroyService']);

Route::get('/finance', [TransaksiController::class, 'listFinance']);
Route::post('/finance', [TransaksiController::class, 'storeFinance']);
Route::delete('/finance/{finance}', [TransaksiController::class, 'destroyFinance']);

Route::get('/notes', [TransaksiController::class, 'listNotes']);
Route::post('/notes', [TransaksiController::class, 'storeNote']);
Route::delete('/notes/{note}', [TransaksiController::class, 'destroyNote']);

Route::get('/mutasi', [TransaksiController::class, 'listMutasi']);
Route::post('/mutasi', [TransaksiController::class, 'storeMutasi']);

Route::get('/report/audit', [ReportController::class, 'audit']);
Route::get('/report/mutasi', [ReportController::class, 'mutasi']);

Route::get('/sewa', [SewaController::class, 'index']);
Route::post('/sewa', [SewaController::class, 'store']);
Route::get('/sewa/{sewa}/history', [SewaController::class, 'history']);

Route::get('/audit', [AuditController::class, 'index']);
Route::get('/audit/aset/{asset}', [AuditController::class, 'detailAset']);

Route::get('/trademark/merek', [TrademarkController::class, 'daftarMerek']);
Route::get('/trademark/permintaan', [TrademarkController::class, 'permintaanList']);
Route::get('/trademark/legalitas', [TrademarkController::class, 'legalitasList']);

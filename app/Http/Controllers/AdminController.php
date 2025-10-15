<?php
namespace App\Http\Controllers;

use App\Models\DataAset;
use App\Models\MasterLokasi;
use App\Models\MasterStatus;
use App\Models\MasterVendor;
use App\Models\ScheduleDataAsuransi;
use App\Models\SingleDataAsuransi;
use App\Models\User;
use App\Models\UserAccessMenu;
use App\Models\UserMenu;
use App\Models\UserRole;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function __construct()
    {
        // samakan dengan CI3: harus login + zona waktu
        // $this->middleware('auth');
        date_default_timezone_set('Asia/Jakarta');
    }

    // =========================
    // Dashboard (index)
    // =========================
    public function index(Request $request)
    {
                                // $data['user'] berdasarkan session nik (CI3: $this->session->userdata('nik'))
        $nik  = session('nik'); // set nilai ini waktu login
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();

        // jabl = jumlahAset_byLokasi (GROUP BY lokasi)
        // versi Eloquent: ambil lokasi dengan hitungan assets (punya > 0) + ambil field lokasi untuk view
        // jabl = jumlahAset_byLokasi (hanya lokasi yg punya aset, urut terbaru)
        $jabl = MasterLokasi::select('id', 'lokasi_nama', 'lokasi_ruangan', 'lokasi_lantai')
            ->withCount(['assets as jml'])            // hitung aset
            ->withMax('assets as last_aset_id', 'id') // id aset terbaru di lokasi tsb
            ->whereHas('assets')                      // cuma yang punya aset
            ->orderByDesc('last_aset_id')             // urut berdasarkan aset terbaru per lokasi
            ->get();

// jabs = jumlahAset_byStatus (hanya status yg punya aset, urut terbaru)
        $jabs = MasterStatus::select('id', 'status_name')
            ->withCount(['assets as jml'])
            ->withMax('assets as last_aset_id', 'id')
            ->whereHas('assets')
            ->orderByDesc('last_aset_id')
            ->get();

        // dcl1 = dataChartArea1 (tahun berjalan, due_date by month, sudah_dimutasi_tgl IS NULL)
        // dcl2 = dataChartArea2 (tahun berjalan, due_date by month, sudah_dimutasi_tgl IS NOT NULL)
        $year = (int) date('Y');
        $dcl1 = $this->chartByMonth($year, true);  // belum dimutasi
        $dcl2 = $this->chartByMonth($year, false); // sudah dimutasi
                                                   // dd([
                                                   //     'dcl1'  => $dcl1['Januari'],
                                                   // ]);
                                                   // kirim ke blade yang sama seperti CI3
        return view('admin.index', [
            'title' => 'Dashboard',
            'user'  => $user,
            'jabl'  => $jabl,
            'jabs'  => $jabs,
            'dcl1'  => $dcl1,
            'dcl2'  => $dcl2,
        ]);
    }

//     public function index(Request $request)
//     {
//         // === user dari sesi NIK (persis CI3) ===
//         $nik  = session('nik');
//         $user = $nik ? User::where('nik', $nik)->first() : $request->user();

//         // === jumlahAset_byLokasi (CI3: LEFT JOIN master_lokasi, GROUP BY b.id_lokasi, ORDER BY b.id DESC) ===
//         // Lokasi
//         $jabl = MasterLokasi::select('id', 'lokasi_nama', 'lokasi_ruangan', 'lokasi_lantai')
//             ->withCount(['assets as jml'])
//             ->withMax('assets as last_aset_id', 'id')
//             ->whereHas('assets')
//             ->orderByDesc('last_aset_id')
//             ->get();

// // Status
//         $jabs = MasterStatus::select('id', 'status_name')
//             ->withCount(['assets as jml'])
//             ->withMax('assets as last_aset_id', 'id')
//             ->whereHas('assets')
//             ->orderByDesc('last_aset_id')
//             ->get();

//         // === dataChartArea1 & dataChartArea2 (format kolom sama persis CI3) ===
//         $year = (int) date('Y');

//         // belum dimutasi (sudah_dimutasi_tgl IS NULL)
//         $dcl1 = DataAset::query()
//             ->selectRaw("
//             SUM(CASE WHEN MONTH(due_date)=1  THEN 1 ELSE 0 END) AS `Januari`,
//             SUM(CASE WHEN MONTH(due_date)=2  THEN 1 ELSE 0 END) AS `Febuary`,
//             SUM(CASE WHEN MONTH(due_date)=3  THEN 1 ELSE 0 END) AS `Maret`,
//             SUM(CASE WHEN MONTH(due_date)=4  THEN 1 ELSE 0 END) AS `April`,
//             SUM(CASE WHEN MONTH(due_date)=5  THEN 1 ELSE 0 END) AS `Mei`,
//             SUM(CASE WHEN MONTH(due_date)=6  THEN 1 ELSE 0 END) AS `Juni`,
//             SUM(CASE WHEN MONTH(due_date)=7  THEN 1 ELSE 0 END) AS `Juli`,
//             SUM(CASE WHEN MONTH(due_date)=8  THEN 1 ELSE 0 END) AS `Agustus`,
//             SUM(CASE WHEN MONTH(due_date)=9  THEN 1 ELSE 0 END) AS `September`,
//             SUM(CASE WHEN MONTH(due_date)=10 THEN 1 ELSE 0 END) AS `October`,
//             SUM(CASE WHEN MONTH(due_date)=11 THEN 1 ELSE 0 END) AS `November`,
//             SUM(CASE WHEN MONTH(due_date)=12 THEN 1 ELSE 0 END) AS `Desember`,
//             COUNT(*) AS `total`
//         ")
//             ->whereYear('due_date', $year)
//             ->whereNull('sudah_dimutasi_tgl')
//             ->get(); // ->get() menghasilkan 1 row (koleksi), sama seperti $this->db->query(...)->result()

//         // sudah dimutasi (sudah_dimutasi_tgl IS NOT NULL)
//         $dcl2 = DataAset::query()
//             ->selectRaw("
//             SUM(CASE WHEN MONTH(due_date)=1  THEN 1 ELSE 0 END) AS `Januari`,
//             SUM(CASE WHEN MONTH(due_date)=2  THEN 1 ELSE 0 END) AS `Febuary`,
//             SUM(CASE WHEN MONTH(due_date)=3  THEN 1 ELSE 0 END) AS `Maret`,
//             SUM(CASE WHEN MONTH(due_date)=4  THEN 1 ELSE 0 END) AS `April`,
//             SUM(CASE WHEN MONTH(due_date)=5  THEN 1 ELSE 0 END) AS `Mei`,
//             SUM(CASE WHEN MONTH(due_date)=6  THEN 1 ELSE 0 END) AS `Juni`,
//             SUM(CASE WHEN MONTH(due_date)=7  THEN 1 ELSE 0 END) AS `Juli`,
//             SUM(CASE WHEN MONTH(due_date)=8  THEN 1 ELSE 0 END) AS `Agustus`,
//             SUM(CASE WHEN MONTH(due_date)=9  THEN 1 ELSE 0 END) AS `September`,
//             SUM(CASE WHEN MONTH(due_date)=10 THEN 1 ELSE 0 END) AS `October`,
//             SUM(CASE WHEN MONTH(due_date)=11 THEN 1 ELSE 0 END) AS `November`,
//             SUM(CASE WHEN MONTH(due_date)=12 THEN 1 ELSE 0 END) AS `Desember`,
//             COUNT(*) AS `total`
//         ")
//             ->whereYear('due_date', $year)
//             ->whereNotNull('sudah_dimutasi_tgl')
//             ->get();

//         // NOTE: jika Blade-mu mengakses seperti CI3 (contoh: $dcl1[0]->Januari), tetap gunakan ->get() (bukan ->first()).

//         return view('admin.index', [
//             'title' => 'Dashboard',
//             'user'  => $user,
//             'jabl'  => $jabl,
//             'jabs'  => $jabs,
//             'dcl1'  => $dcl1,
//             'dcl2'  => $dcl2,
//         ]);
//     }

    /**
     * Helper: buat struktur agregat bulanan seperti hasil query CI3 (label bulan indo + total).
     * $notMutated = true => WHERE sudah_dimutasi_tgl IS NULL; false => IS NOT NULL
     */
    protected function chartByMonth(int $year, bool $notMutated = true): array
    {
        // ambil count per MONTH(due_date)
        $q = DataAset::query()
            ->selectRaw('MONTH(due_date) as m, COUNT(id) as c')
            ->whereYear('due_date', $year);

        if ($notMutated) {
            $q->whereNull('sudah_dimutasi_tgl');
        } else {
            $q->whereNotNull('sudah_dimutasi_tgl');
        }

        $pairs = $q->groupBy('m')->pluck('c', 'm'); // [ m => c ]

        // susun urutan bulan dan total seperti CI3 (termasuk label "Febuary" mengikuti ejaan di file-mu)
        $labels = ['Januari', 'Febuary', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'October', 'November', 'Desember'];
        $result = [];
        $total  = 0;
        for ($m = 1; $m <= 12; $m++) {
            $val                     = (int) ($pairs[$m] ?? 0);
            $result[$labels[$m - 1]] = $val;
            $total += $val;
        }
        $result['total'] = $total;
        return $result;
    }

    // =========================
    // Role (list+insert)
    // =========================
    public function role(Request $request)
    {
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();
        $role = UserRole::orderBy('id', 'asc')->get();

        // submit insert (CI3: form_validation + insert)
        if ($request->isMethod('post')) {
            $data = $request->validate(['role' => 'required|string|trim|max:128']);
            UserRole::create(['role' => $data['role']]);
            Session::flash('message', '<div class="alert alert-success" role="alert">New role has been inserted!</div>');
            return Redirect::to('/admin/role');
        }

        return view('admin.role', [
            'title' => 'Role',
            'user'  => $user,
            'role'  => $role,
        ]);
    }

    // =========================
    // Role Access (halaman)
    // =========================
    public function roleaccess($role_id, Request $request)
    {
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();

        $role  = UserRole::whereKey($role_id)->firstOrFail();
        $menus = UserMenu::where('id', '!=', 1)->orderBy('id')->get();
        return view('admin.roleaccess', [
            'title' => 'Role',
            'user'  => $user,
            'role'  => $role,
            'menu'  => $menus,
        ]);
    }

    // =========================
    // Toggle Role <-> Menu Access (grant/revoke)
    // =========================
    public function changesaccess(Request $request)
    {
        $data = $request->validate([
            'roleId' => 'required|integer|exists:user_role,id',
            'menuId' => 'required|integer|exists:user_menu,id',
        ]);

        $found = UserAccessMenu::where([
            'role_id' => $data['roleId'],
            'menu_id' => $data['menuId'],
        ])->first();

        if ($found) {
            $found->delete();
        } else {
            UserAccessMenu::create([
                'role_id' => $data['roleId'],
                'menu_id' => $data['menuId'],
            ]);
        }

        Session::flash('message', '<div class="alert alert-success" role="alert">Access changed!</div>');
        // CI3 tidak return redirect eksplisit—biasanya dipanggil via AJAX
        return response()->json(['status' => true]);
    }

    // =========================
    // Role Update
    // =========================
    public function roleUpdate(Request $request)
    {
        $data = $request->validate([
            'id'   => 'required|integer|exists:user_role,id',
            'role' => 'required|string|trim|max:128',
        ]);

        UserRole::whereKey($data['id'])->update(['role' => $data['role']]);
        Session::flash('message', '<div class="alert alert-success" role="alert">Role name has been changed!</div>');
        return Redirect::to('/admin/role');
    }

    // =========================
    // Role Delete
    // =========================
    public function roleDelete(Request $request)
    {
        $data = $request->validate(['id' => 'required|integer|exists:user_role,id']);
        UserRole::whereKey($data['id'])->delete();
        Session::flash('message', '<div class="alert alert-success" role="alert">Role name has been deleted!</div>');
        return Redirect::to('/admin/role');
    }

    // =========================
    // Schedule (halaman)
    // =========================
    public function schedule(Request $request)
    {
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();

        $dvendor         = MasterVendor::orderBy('vendor_name')->get()->toArray();
        $dschedule       = ScheduleDataAsuransi::orderBy('schedule_date', 'asc')->get()->toArray();
        $getopenschedule = ScheduleDataAsuransi::where('schedule_status', 'Open')->orderBy('schedule_date', 'asc')->get()->toArray();

        // count_stat_open(): status Open & today >= schedule_reminder
        $today         = Carbon::today()->toDateString();
        $dscheduleopen = ScheduleDataAsuransi::where('schedule_status', 'Open')
            ->whereDate('schedule_reminder', '<=', $today)
            ->get()
            ->toArray();

        $dasuransi = SingleDataAsuransi::orderBy('id', 'desc')->get()->toArray();

        return view('admin.schedule', [
            'title'           => 'Schedule',
            'user'            => $user,
            'dvendor'         => $dvendor,
            'dschedule'       => $dschedule,
            'dscheduleopen'   => $dscheduleopen,
            'getopenschedule' => $getopenschedule,
            'dasuransi'       => $dasuransi,
        ]);
    }

    // =========================
    // Datatables: Schedule (JSON)
    // =========================
    public function ajax_list_schedule(Request $request)
    {
        // kolom yang ditampilkan CI3: status, tgl, reminder, type, notes, action
        $columns = ['schedule_status', 'schedule_date', 'schedule_reminder', 'schedule_type', 'schedule_notes'];

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value');

        $orderColIndex = (int) data_get($request->input('order', []), '0.column', 2);
        $orderDir      = data_get($request->input('order', []), '0.dir', 'asc');
        $orderCol      = $columns[$orderColIndex] ?? 'schedule_reminder';

        $base = ScheduleDataAsuransi::query();

        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function ($q) use ($search) {
                $q->where('schedule_status', 'like', "%{$search}%")
                    ->orWhere('schedule_type', 'like', "%{$search}%")
                    ->orWhere('schedule_notes', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $r) {
            // badge status + tombol delete (disable jika Close)
            if ($r->schedule_status === 'Open') {
                $status_view    = '<span class="badge bg-danger text-white" style="font-size: 100%;">Open</span>';
                $display_delete = '<a class="btn btn-sm btn-danger m-1 py-0" href="javascript:void(0)" title="Hapus" onclick="delete_schedule(\'' . $r->id . '\')"><i class="fas fa-fw fa-trash"></i> Delete</a>';
            } else {
                $status_view    = '<span class="badge bg-primary text-white" style="font-size: 100%;">Close</span>';
                $display_delete = '<button class="btn btn-sm btn-danger m-1 py-0" disabled="disabled" style="cursor: not-allowed;"> Delete</button>';
            }

            $data[] = [
                $status_view,
                $r->schedule_date ? Carbon::parse($r->schedule_date)->format('d-m-Y') : '',
                $r->schedule_reminder ? Carbon::parse($r->schedule_reminder)->format('d-m-Y') : '',
                (string) $r->schedule_type,
                (string) $r->schedule_notes,
                $display_delete,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    // =========================
    // Insert Schedule (AJAX)
    // =========================
    public function ajax_insert_formschedule(Request $request)
    {
        $data = $request->validate([
            'schedule_type'   => 'required|string|max:50',
            'schedule_status' => 'required|in:Open,Close',
            'schedule_date'   => 'required|date',
            'schedule_notes'  => 'nullable|string',
            'fsc_dibuat_oleh' => 'required|string|max:255',
        ]);

        $date     = Carbon::parse($data['schedule_date']);
        $reminder = $date->copy()->subMonth()->toDateString();

        ScheduleDataAsuransi::create([
            'schedule_status'    => $data['schedule_status'],
            'schedule_reminder'  => $reminder,
            'schedule_date'      => $date->toDateString(),
            'schedule_type'      => $data['schedule_type'],
            'schedule_notes'     => $data['schedule_notes'] ?? null,
            'schedule_createdat' => now(),
            'schedule_createdby' => $data['fsc_dibuat_oleh'],
        ]);

        return response()->json(['status' => true]);
    }

    // =========================
    // Delete Schedule (AJAX)
    // =========================
    public function ajax_delete_schedule($id)
    {
        ScheduleDataAsuransi::whereKey($id)->delete();
        return response()->json(['status' => true]);
    }

    // =========================
    // Datatables: Asuransi (JSON)
    // =========================
    public function ajax_list_asuransi(Request $request)
    {
        // kolom tampil CI3:
        // vendor_name, asuransi_telp, asuransi_polis, asuransi_jenis,
        // asuransi_masaberlaku (tgl), sisa hari (badge), notes, asuransi_done, action
        $columns = [
            'vendor_name', 'asuransi_telp', 'asuransi_polis', 'asuransi_jenis', 'asuransi_masaberlaku', 'asuransi_notes', 'asuransi_done',
        ];

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value');

        $orderColIndex = (int) data_get($request->input('order', []), '0.column', 0);
        $orderDir      = data_get($request->input('order', []), '0.dir', 'asc');
        $orderCol      = $columns[$orderColIndex] ?? 'id';

        // Join seperti CI3: master_vendor.id = single_data_asuransi.asuransi_name
        $base = SingleDataAsuransi::query()
            ->leftJoin('master_vendor', 'master_vendor.id', '=', 'single_data_asuransi.asuransi_name')
            ->select(['single_data_asuransi.*', 'master_vendor.vendor_name']);

        $recordsTotal = (clone $base)->count();

        if ($search) {
            $base->where(function ($q) use ($search) {
                $q->where('vendor_name', 'like', "%{$search}%")
                    ->orWhere('asuransi_name', 'like', "%{$search}%")
                    ->orWhere('asuransi_telp', 'like', "%{$search}%")
                    ->orWhere('asuransi_polis', 'like', "%{$search}%")
                    ->orWhere('asuransi_jenis', 'like', "%{$search}%")
                    ->orWhere('asuransi_masaberlaku', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();

        // urutkan
        $base->orderBy($orderCol, $orderDir);

        $rows = $base->skip($start)->take($length)->get();

        $today = Carbon::today();
        $data  = [];
        foreach ($rows as $r) {
            // hitung sisa hari (positif kalau belum lewat, negatif kalau sudah lewat)
            $tgl1     = $r->asuransi_masaberlaku ? Carbon::parse($r->asuransi_masaberlaku) : null;
            $sisahari = '';
            if ($tgl1) {
                $d = $today->diffInDays($tgl1, false); // negatif kalau lewat
                if ($d < 0) {
                    $sisahari = '<span class="badge bg-danger text-white" style="font-size: 100%;">- ' . abs($d) . ' Hari</span>';
                } else {
                    $sisahari = '<span class="badge bg-info text-white" style="font-size: 100%;">' . $d . ' Hari</span>';
                }
            }

            $action = '<a class="btn btn-sm btn-warning m-1 py-0" title="Update Status Pembayaran Asuransi" href="javascript:void(0)" onclick="edit_asuransi_statusPel(\'' . $r->id . '\')"><i class="glyphicon glyphicon-file"></i> Update Status Pembayaran</a>';

            $data[] = [
                (string) $r->vendor_name,
                (string) $r->asuransi_telp,
                (string) $r->asuransi_polis,
                (string) $r->asuransi_jenis,
                $r->asuransi_masaberlaku ? Carbon::parse($r->asuransi_masaberlaku)->format('d-m-Y') : '',
                $sisahari,
                (string) $r->asuransi_notes,
                (string) $r->asuransi_done,
                $action,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    // =========================
    // Insert Asuransi (AJAX)
    // =========================
    public function ajax_insert_formasuransi(Request $request)
    {
        // Catatan: di CI3, asuransi_name dipakai menyimpan ID vendor (di-join ke master_vendor.id)
        $data = $request->validate([
            'asuransi_name'        => 'required|string', // berisi ID vendor (string/number), mengikuti pola CI3
            'asuransi_telp'        => 'nullable|string|max:255',
            'asuransi_polis'       => 'nullable|string|max:255',
            'asuransi_jenis'       => 'nullable|string|max:255',
            'asuransi_masaberlaku' => 'nullable|date',
            'asuransi_notes'       => 'nullable|string',
            'fasu_dibuat_oleh'     => 'required|string|max:255',
        ]);

        SingleDataAsuransi::create([
            'asuransi_name'        => $data['asuransi_name'],
            'asuransi_telp'        => $data['asuransi_telp'] ?? null,
            'asuransi_polis'       => $data['asuransi_polis'] ?? null,
            'asuransi_jenis'       => $data['asuransi_jenis'] ?? null,
            'asuransi_masaberlaku' => $data['asuransi_masaberlaku'] ?? null,
            'asuransi_notes'       => $data['asuransi_notes'] ?? null,
            'asuransi_done'        => 'pending',
            'asuransi_done_date'   => null,
            'as_created_at'        => now(),
            'as_created_by'        => $data['fasu_dibuat_oleh'],
        ]);

        return response()->json(['status' => true]);
    }

    // =========================
    // Ambil satu baris Asuransi (AJAX)
    // =========================
    public function ajax_edit_asuransi_status($id)
    {
        $row = SingleDataAsuransi::whereKey($id)->firstOrFail();
        return response()->json($row);
    }

    // =========================
    // Update Status Pembayaran Asuransi (AJAX)
    // =========================
    public function ajax_update_asuransistatusPelAsu(Request $request)
    {
        $data = $request->validate([
            'id'            => 'required|integer|exists:single_data_asuransi,id',
            'asuransi_done' => 'required|in:pending,selesai',
        ]);

        // update tabel single_data_asuransi
        SingleDataAsuransi::whereKey($data['id'])->update([
            'asuransi_done'      => $data['asuransi_done'],
            'asuransi_done_date' => Carbon::today()->toDateString(),
        ]);

        // CI3: update schedule_data_asuransi SET schedule_status='Close' WHERE id = {id}
        // (mengikuti persis perilaku CI3 meskipun id bisa jadi bukan FK antar tabel)
        ScheduleDataAsuransi::whereKey($data['id'])->update([
            'schedule_status' => 'Close',
        ]);

        return response()->json(['status' => true]);
    }
}

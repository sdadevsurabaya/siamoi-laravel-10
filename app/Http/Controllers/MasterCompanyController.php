<?php
namespace App\Http\Controllers;

use App\Models\MasterCompany;
use App\Models\MasterLokasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterCompanyController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
    }

    /** Ambil user login dari session nik (sama seperti pola di MasterController) */
    protected function user(): ?User
    {
        $nik = session('nik');
        return $nik ? User::where('nik', $nik)->first() : null;
    }

    /* ======================= PAGES (WEB) ======================= */

    /** company: halaman master company */
    public function company()
    {
        return view('master.company_view', [
            'user'  => $this->user(),
            'title' => 'Perusahaan',
        ]);
    }

    /* ======================= API (JSON) ======================= */

    /** ajax_list_company: datatables server-side list */
    public function ajax_list_company(Request $request)
    {
        try {
            // urutan kolom mengikuti tampilan tabel
            $columns = ['company_kode', 'company_name', 'company_address', 'company_telp'];

            $draw   = (int) $request->input('draw', 0);
            $start  = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            if ($length <= 0) {
                $length = 10;
            }

            $search = (string) $request->input('search.value', '');

            $base = MasterCompany::query();

            // filtering (search global)
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('company_kode', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('company_address', 'like', "%{$search}%")
                        ->orWhere('company_telp', 'like', "%{$search}%");
                });
            }

            $recordsTotal    = MasterCompany::count();
            $recordsFiltered = (clone $base)->count();

            // ordering
            $orderColIdx = (int) data_get($request->input('order', []), '0.column', 0);
            $orderDir    = (string) data_get($request->input('order', []), '0.dir', 'asc');
            $orderCol    = $columns[$orderColIdx] ?? 'company_name';
            $orderDir    = in_array(strtolower($orderDir), ['asc', 'desc']) ? $orderDir : 'asc';

            $rows = $base->orderBy($orderCol, $orderDir)
                ->skip($start)
                ->take($length)
                ->get(['id', 'company_kode', 'company_name', 'company_address', 'company_telp']);

            // bentuk data untuk datatables
            $data = $rows->map(function ($r) {
                $action = '<div class="d-flex flex-wrap">
                    <a class="btn btn-sm btn-primary m-1 py-0" href="javascript:void(0)" onclick="edit_company(' . $r->id . ')"><i class="fas fa-edit"></i> Update</a>
                    <a class="btn btn-sm btn-danger  m-1 py-0" href="javascript:void(0)" onclick="delete_company(' . $r->id . ')"><i class="fas fa-trash"></i> Delete</a>
                </div>';

                return [
                    $r->company_kode,
                    $r->company_name,
                    $r->company_address,
                    $r->company_telp,
                    $action,
                ];
            });

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ], 200);
        } catch (\Throwable $e) {
            // biar DataTables gak merah kalau ada error
            return response()->json([
                'draw'            => (int) $request->input('draw', 0),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => $e->getMessage(),
            ], 500);
        }
    }

    /** ajax_add_company: create */
    public function ajax_add_company(Request $request)
    {
        $v = Validator::make($request->all(), [
            'company_kode'    => 'required|string|max:50',
            'company_name'    => 'required|string|max:150',
            'company_address' => 'required|string|max:255',
            'company_telp'    => 'required|string|max:50',
            // opsional jika dipakai di form:
            'company_info'    => 'nullable|string',
        ]);

        if ($v->fails()) {
            return response()->json(['status' => false, 'errors' => $v->errors()], 422);
        }

        MasterCompany::create($v->validated());
        return response()->json(['status' => true], 200);
    }

    /** ajax_edit_company: get by id */
    public function ajax_edit_company($id)
    {
        $c = MasterCompany::find($id);
        if (! $c) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        return response()->json(
            $c->only(['id', 'company_kode', 'company_name', 'company_address', 'company_telp', 'company_info']),
            200
        );
    }

    /** ajax_update_company: update */
    public function ajax_update_company(Request $request)
    {
        $v = Validator::make($request->all(), [
            // penting: pakai nama tabel sebenarnya: master_company (bukan plural)
            'id'              => 'required|integer|exists:master_company,id',
            'company_kode'    => 'required|string|max:50',
            'company_name'    => 'required|string|max:150',
            'company_address' => 'required|string|max:255',
            'company_telp'    => 'required|string|max:50',
            'company_info'    => 'nullable|string',
        ]);

        if ($v->fails()) {
            return response()->json(['status' => false, 'errors' => $v->errors()], 422);
        }

        $data = $v->validated();
        $c    = MasterCompany::find($data['id']);
        $c->update([
            'company_kode'    => $data['company_kode'],
            'company_name'    => $data['company_name'],
            'company_address' => $data['company_address'],
            'company_telp'    => $data['company_telp'],
            'company_info'    => $data['company_info'] ?? $c->company_info,
        ]);

        return response()->json(['status' => true], 200);
    }

    /** ajax_delete_company: delete */
    public function ajax_delete_company($id)
    {
        $c = MasterCompany::find($id);
        if (! $c) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        $c->delete();
        return response()->json(['status' => true], 200);
    }

    /** gets_id_company: dropdown lokasi by company (string "id|nama" juga didukung) */
    public function gets_id_company(Request $r)
    {
        $id     = $r->post('id_company');
        $idcomp = strstr($id, '|', true) ?: $id;
        $data   = MasterLokasi::query()->where('id_company', $idcomp)->get();
        return response()->json($data);
    }

    /** audit_gets_id_company: dropdown lokasi by company (khusus modul audit) */
    public function audit_gets_id_company(Request $r)
    {
        $idcomp = $r->post('id_company');
        $data   = MasterLokasi::query()->where('id_company', $idcomp)->get();
        return response()->json($data);
    }
}

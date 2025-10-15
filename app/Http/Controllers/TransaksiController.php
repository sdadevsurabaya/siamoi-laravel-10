<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\DataAset,MasterLokasi,ScheduleAset,TransFinance,TransMutasi,TransNotes,TransServices,User;

class TransaksiController extends Controller
{
    // Services
    public function listServices(Request $request)
    {
        $q = TransServices::with(['asset','schedule']);
        if ($request->filled('id_data_aset')) $q->where('id_data_aset', $request->integer('id_data_aset'));
        return $q->paginate($request->integer('per_page', 15));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'id_data_aset' => 'required|exists:data_aset,id',
            'id_schedule' => 'nullable|exists:schedule_aset,id',
            'services_type' => 'nullable|string|max:50',
            'services_desc' => 'nullable|string',
            'services_done' => 'nullable|in:0,1'
        ]);
        $svc = TransServices::create($data);
        return response()->json($svc, 201);
    }

    public function updateService(Request $request, TransServices $service)
    {
        $data = $request->validate([
            'id_schedule' => 'sometimes|exists:schedule_aset,id',
            'services_type' => 'sometimes|string|max:50',
            'services_desc' => 'nullable|string',
            'services_done' => 'nullable|in:0,1'
        ]);
        $service->update($data);
        return response()->json($service);
    }

    public function destroyService(TransServices $service)
    {
        $service->delete();
        return response()->noContent();
    }

    // Finance
    public function listFinance(Request $request)
    {
        $q = TransFinance::with(['asset','vendor']);
        if ($request->filled('id_data_aset')) $q->where('id_data_aset', $request->integer('id_data_aset'));
        return $q->paginate($request->integer('per_page', 15));
    }

    public function storeFinance(Request $request)
    {
        $data = $request->validate([
            'id_data_aset' => 'required|exists:data_aset,id',
            'id_vendor' => 'nullable|exists:master_vendor,id',
            'finance_type' => 'nullable|string|max:50',
            'finance_desc' => 'nullable|string',
            'amount' => 'nullable|numeric'
        ]);
        $fin = TransFinance::create($data);
        return response()->json($fin, 201);
    }

    public function destroyFinance(TransFinance $finance)
    {
        $finance->delete();
        return response()->noContent();
    }

    // Notes
    public function listNotes(Request $request)
    {
        $q = TransNotes::with('asset');
        if ($request->filled('id_data_aset')) $q->where('id_data_aset', $request->integer('id_data_aset'));
        return $q->paginate($request->integer('per_page', 15));
    }

    public function storeNote(Request $request)
    {
        $data = $request->validate([
            'id_data_aset' => 'required|exists:data_aset,id',
            'note' => 'required|string'
        ]);
        $note = TransNotes::create($data);
        return response()->json($note, 201);
    }

    public function destroyNote(TransNotes $note)
    {
        $note->delete();
        return response()->noContent();
    }

    // Mutasi
    public function listMutasi(Request $request)
    {
        $q = TransMutasi::with(['asset','lokasi','pic']);
        if ($request->filled('mutasi_id_data_aset')) $q->where('mutasi_id_data_aset', $request->integer('mutasi_id_data_aset'));
        return $q->paginate($request->integer('per_page', 15));
    }

    public function storeMutasi(Request $request)
    {
        $data = $request->validate([
            'mutasi_id_data_aset' => 'required|exists:data_aset,id',
            'mutasi_locations' => 'required|exists:master_lokasi,id',
            'mutasi_pic' => 'required|exists:user,id',
            'mutasi_desc' => 'nullable|string'
        ]);
        $mut = TransMutasi::create($data);
        return response()->json($mut, 201);
    }

}

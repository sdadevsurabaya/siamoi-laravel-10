<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\AttachmentsDataAset,DataAset,MasterCompany,MasterLokasi,MasterMerek,MasterStatus,MasterVendor;

class MasterController extends Controller
{
    // Lokasi
    public function listLokasi()
    {
        return MasterLokasi::with('company')->orderBy('lokasi_nama')->get();
    }

    public function storeLokasi(Request $request)
    {
        $data = $request->validate([
            'lokasi_nama' => 'required|string|max:150',
            'lokasi_ruangan' => 'nullable|string|max:150',
            'lokasi_lantai' => 'nullable|string|max:50',
            'id_company' => 'nullable|exists:master_company,id'
        ]);
        return response()->json(MasterLokasi::create($data), 201);
    }

    public function updateLokasi(Request $request, MasterLokasi $lokasi)
    {
        $data = $request->validate([
            'lokasi_nama' => 'sometimes|string|max:150',
            'lokasi_ruangan' => 'nullable|string|max:150',
            'lokasi_lantai' => 'nullable|string|max:50',
            'id_company' => 'nullable|exists:master_company,id'
        ]);
        $lokasi->update($data);
        return response()->json($lokasi);
    }

    public function destroyLokasi(MasterLokasi $lokasi)
    {
        $lokasi->delete();
        return response()->noContent();
    }

    // Vendor
    public function listVendor()
    {
        return MasterVendor::orderBy('vendor_name')->get();
    }

    public function storeVendor(Request $request)
    {
        $data = $request->validate([
            'vendor_name' => 'required|string|max:150',
            'vendor_address' => 'nullable|string',
            'vendor_phone' => 'nullable|string|max:50',
        ]);
        return response()->json(MasterVendor::create($data), 201);
    }

    public function updateVendor(Request $request, MasterVendor $vendor)
    {
        $data = $request->validate([
            'vendor_name' => 'sometimes|string|max:150',
            'vendor_address' => 'nullable|string',
            'vendor_phone' => 'nullable|string|max:50',
        ]);
        $vendor->update($data);
        return response()->json($vendor);
    }

    public function destroyVendor(MasterVendor $vendor)
    {
        $vendor->delete();
        return response()->noContent();
    }

    // Merek & Status
    public function listMerek()
    {
        return MasterMerek::orderBy('nama_merek')->get();
    }

    public function listStatus()
    {
        return MasterStatus::orderBy('status_name')->get();
    }

    // Data Aset
    public function listAset(Request $request)
    {
        $q = DataAset::query()->with(['lokasi','merek','status']);
        if ($s = $request->get('q')) {
            $q->where(function($w) use ($s) {
                $w->where('aset_name','like',"%{$s}%")->orWhere('aset_tag','like',"%{$s}%");
            });
        }
        if ($request->filled('id_lokasi')) $q->where('id_lokasi', $request->integer('id_lokasi'));
        if ($request->filled('id_status')) $q->where('id_status', $request->integer('id_status'));
        return $q->paginate($request->integer('per_page', 15));
    }

    public function storeAset(Request $request)
    {
        $data = $request->validate([
            'aset_tag' => 'required|string|max:100|unique:data_aset,aset_tag',
            'aset_name' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:master_lokasi,id',
            'id_status' => 'nullable|exists:master_status,id',
            'id_merek' => 'nullable|exists:master_merek,id',
            'aset_noref' => 'nullable|string|max:150',
            'is_lva' => 'nullable|in:0,1',
        ]);
        $asset = DataAset::create($data);
        return response()->json($asset, 201);
    }

    public function showAset(DataAset $asset)
    {
        return $asset->load(['lokasi','merek','status','attachments','services','finance','histories','notes']);
    }

    public function updateAset(Request $request, DataAset $asset)
    {
        $data = $request->validate([
            'aset_tag' => 'sometimes|string|max:100|unique:data_aset,aset_tag,'.$asset->id,
            'aset_name' => 'sometimes|string|max:255',
            'id_lokasi' => 'sometimes|exists:master_lokasi,id',
            'id_status' => 'sometimes|exists:master_status,id',
            'id_merek' => 'sometimes|exists:master_merek,id',
            'aset_noref' => 'nullable|string|max:150',
            'is_lva' => 'nullable|in:0,1',
        ]);
        $asset->update($data);
        return response()->json($asset);
    }

    public function destroyAset(DataAset $asset)
    {
        $asset->delete();
        return response()->noContent();
    }

    // Attachments Aset
    public function uploadAsetAttachment(Request $request, DataAset $asset)
    {
        $data = $request->validate([
            'file' => 'required|file|max:10240',
            'description' => 'nullable|string'
        ]);
        $path = $request->file('file')->store('aset_attachments','public');
        $att = AttachmentsDataAset::create([
            'id_data_aset' => $asset->id,
            'filename' => basename($path),
            'filepath' => $path,
            'description' => $request->get('description'),
        ]);
        return response()->json($att, 201);
    }

    public function destroyAsetAttachment(AttachmentsDataAset $attachment)
    {
        $attachment->delete();
        return response()->noContent();
    }

}

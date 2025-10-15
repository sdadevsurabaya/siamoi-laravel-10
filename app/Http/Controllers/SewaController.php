<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\DataAsetSewa;

class SewaController extends Controller
{
    public function index(Request $request)
    {
        $q = DataAsetSewa::with(['lokasi','vendor','pic']);
        if ($s = $request->get('q')) {
            $q->where('aset_name','like',"%{$s}%");
        }
        return $q->paginate($request->integer('per_page', 15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'aset_name' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:master_lokasi,id',
            'id_vendor' => 'nullable|exists:master_vendor,id',
            'checked_out_to' => 'nullable|exists:user,id'
        ]);
        $row = DataAsetSewa::create($data);
        return response()->json($row, 201);
    }

    public function history(DataAsetSewa $sewa)
    {
        return $sewa->load('histories.user');
    }

}

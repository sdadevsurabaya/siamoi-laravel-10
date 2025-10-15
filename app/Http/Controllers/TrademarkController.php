<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\HeaderTLegalitas,HeaderTPermintaan,MasterStatusTrademark;

class TrademarkController extends Controller
{
    public function daftarMerek(Request $request)
    {
        return MasterStatusTrademark::orderBy('status')->get();
    }

    public function permintaanList()
    {
        return HeaderTPermintaan::orderByDesc('id')->paginate(20);
    }

    public function legalitasList()
    {
        return HeaderTLegalitas::orderByDesc('id')->paginate(20);
    }

}

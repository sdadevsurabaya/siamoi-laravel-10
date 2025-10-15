<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\DataAset,TransServices;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        // Assets needing audit can be inferred from schedule/services not done
        $q = TransServices::with(['asset','schedule'])->where('services_done', 0);
        return $q->paginate($request->integer('per_page', 15));
    }

    public function detailAset(DataAset $asset)
    {
        return $asset->load(['lokasi','histories.user','services','notes']);
    }

}

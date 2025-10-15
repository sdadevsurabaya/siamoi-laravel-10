<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\TransMutasi,TransServices;

class ReportController extends Controller
{
    public function audit(Request $request)
    {
        // Simple audit report using services & schedules
        $q = TransServices::with(['asset.lokasi','schedule']);
        if ($request->filled('date_from')) $q->whereDate('created_at','>=',$request->date('date_from'));
        if ($request->filled('date_to')) $q->whereDate('created_at','<=',$request->date('date_to'));
        return $q->paginate($request->integer('per_page', 15));
    }

    public function mutasi(Request $request)
    {
        $q = TransMutasi::with(['asset','lokasi','pic']);
        if ($request->filled('date_from')) $q->whereDate('created_at','>=',$request->date('date_from'));
        if ($request->filled('date_to')) $q->whereDate('created_at','<=',$request->date('date_to'));
        return $q->paginate($request->integer('per_page', 15));
    }

}

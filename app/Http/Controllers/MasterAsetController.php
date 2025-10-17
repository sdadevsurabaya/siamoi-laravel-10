<?php
namespace App\Http\Controllers;

use App\Models\DataAset;
use Illuminate\Http\Request;

class MasterAsetController extends Controller
{
    // CI3: data_aset_view (halaman)
    public function data_aset_view(Request $request)
    {
        $title = 'Data Aset';
        return view('master.data_aset_view', compact('title'));
    }

    // CI3: page_insert_aset (stub tombol tambah)
    public function page_insert_aset()
    {
        $title = 'Tambah Data Aset';
        return view('master.page_insert_aset', compact('title'));
    }

    // CI3: ajax_list_data_aset — pure Eloquent (dengan image & ref di 2 kolom pertama)
    public function ajax_list_data_aset(Request $request)
    {
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // Mapping index kolom DataTables -> kolom DB untuk sorting
        // 0 (image) & 8 (action) tidak bisa di-sort
        $columnsMap = [
            0 => null, // image
            1 => 'data_aset.aset_noref',
            2 => 'data_aset.aset_tag',
            3 => 'g.nama_group_jenis_aset',
            4 => 'data_aset.aset_name',
            5 => 'l.lokasi_nama',
            6 => 'data_aset.is_lva',
            7 => 'pic.name',
            8 => null, // action
        ];
        $orderColIndex = (int) data_get($request->input('order', []), '0.column', 1);
        $orderDir      = data_get($request->input('order', []), '0.dir', 'asc') === 'desc' ? 'desc' : 'asc';
        $orderBy       = $columnsMap[$orderColIndex] ?? 'data_aset.id';
        if ($columnsMap[$orderColIndex] === null) {
            $orderBy = 'data_aset.id'; // fallback kalau user klik kolom yang tak bisa di-sort
        }

        $base = DataAset::query()
            ->from('data_aset')
            ->leftJoin('group_jenis_aset as g', 'g.id', '=', 'data_aset.id_group_jenis_aset')
            ->leftJoin('master_lokasi as l', 'l.id', '=', 'data_aset.id_lokasi')
            ->leftJoin('user as pic', 'pic.id', '=', 'data_aset.checked_out_to') // PIC Aset
            ->select([
                'data_aset.*',
                'g.nama_group_jenis_aset',
                'l.lokasi_nama', 'l.lokasi_ruangan', 'l.lokasi_lantai',
                'pic.name as pic_name',
            ]);

        $recordsTotal = (clone $base)->count('data_aset.id');

        if ($search !== '') {
            $like = '%' . str_replace('%', '\%', $search) . '%';
            $base->where(function ($q) use ($like) {
                $q->where('g.nama_group_jenis_aset', 'like', $like)
                    ->orWhere('data_aset.aset_tag', 'like', $like)
                    ->orWhere('data_aset.aset_name', 'like', $like)
                    ->orWhere('data_aset.is_lva', 'like', $like)
                    ->orWhere('data_aset.aset_noref', 'like', $like)
                    ->orWhere('l.lokasi_nama', 'like', $like)
                    ->orWhere('l.lokasi_ruangan', 'like', $like)
                    ->orWhere('l.lokasi_lantai', 'like', $like)
                    ->orWhere('pic.name', 'like', $like);
            });
        }

        $recordsFiltered = (clone $base)->count('data_aset.id');

        $rows = $base->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $notImg = asset('assets/img/not_img.png');

        $data = [];
        foreach ($rows as $row) {
            $imgUrl = $row->aset_photoimage
                ? asset('assets/aset-img/' . $row->aset_photoimage)
                : $notImg;
            $imgTag = '<img src="' . $imgUrl . '" class="img-fluid" style="width:120px">';

            $lokasi = trim(
                ($row->lokasi_nama ?? '') . ' ' .
                ($row->lokasi_ruangan ?? '') . ' ' .
                ($row->lokasi_lantai ?? '')
            );

            $actionHtml =
            '<div class="btn-group" role="group">' .
            '<a href="' . url('master/aset/' . $row->id) . '" class="btn btn-sm btn-primary" title="Detail"><i class="fa fa-search"></i></a>' .
            '<a href="' . url('master/aset/' . $row->id . '/edit') . '" class="btn btn-sm btn-warning" title="Edit"><i class="fa fa-edit"></i></a>' .
            '<button type="button" class="btn btn-sm btn-info" title="Audit" onclick="audit_data_aset_byid(' . $row->id . ')"><i class="fas fa-clipboard-check"></i></button>' .
            '<button type="button" class="btn btn-sm btn-dark" title="Mutasi" onclick="form_mutasi_byid(' . $row->id . ')"><i class="fas fa-exchange-alt"></i></button>' .
            '<button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="delete_data_aset(' . $row->id . ')"><i class="fa fa-trash"></i></button>' .
                '</div>';

            $data[] = [
                $imgTag,                     // 0: image aset
                $row->aset_noref,            // 1: ref aset
                $row->aset_tag,              // 2
                $row->nama_group_jenis_aset, // 3
                $row->aset_name,             // 4
                $lokasi,                     // 5
                $row->is_lva,                // 6
                $row->pic_name ?? '-',       // 7: PIC Aset
                $actionHtml,                 // 8: Action
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

}

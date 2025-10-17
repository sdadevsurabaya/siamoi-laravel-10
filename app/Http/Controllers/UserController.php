<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =========================
    // My Profile (index)
    // =========================
    public function index(Request $request)
    {
        // user berdasarkan sesi nik (mirip CI3)
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->first() : $request->user();

        // kirim variabel yg sama; urusan header/topbar bisa di-handle di Blade
        return view('user.index', [
            'title'    => 'My Profile',
            'user'     => $user,
            'is_admin' => (int) ($user->role_id ?? 0) === 1,
        ]);
    }

    // =========================
    // Update Profile (CI: edit)
    // =========================
    public function updateProfile(Request $request)
    {
        // validasi minimal sama dengan CI
        $data = $request->validate([
            'email'      => ['required', 'email'], // CI: where by email
            'name'       => ['required', 'string', 'max:255'],
            'nik'        => ['required', 'string', 'max:128'],
            'department' => ['nullable', 'string', 'max:255'],
            'bagian'     => ['nullable', 'string', 'max:255'],
            'jabatan'    => ['nullable', 'string', 'max:255'],
            'no_telp'    => ['nullable', 'string', 'max:255'],
            'image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ]);

        // temukan user via email (meniru CI)
        $user = User::where('email', $data['email'])->firstOrFail();

        // handle upload image (folder sama seperti CI: public/assets/img/profile)
        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $newName  = uniqid('pf_') . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('assets/img/profile');

            if (! is_dir($destPath)) {
                @mkdir($destPath, 0777, true);
            }

            $file->move($destPath, $newName);

            // hapus foto lama kalau bukan default.jpg
            if ($user->image && $user->image !== 'default.jpg') {
                @unlink($destPath . '/' . $user->image);
            }

            $user->image = $newName;
        }

        // update field lain
        $user->name         = $data['name'];
        $user->nik          = $data['nik'];
        $user->department   = $data['department'] ?? null;
        $user->bagian       = $data['bagian'] ?? null;
        $user->jabatan      = $data['jabatan'] ?? null;
        $user->no_telp      = $data['no_telp'] ?? null;
        $user->date_updated = time(); // mengikuti skema DB-mu

        $user->save();

        return back()->with('message', '<div class="alert alert-success" role="alert">Your profile has been updated</div>');
    }

    // =========================
    // Change Password (CI: changepassword)
    // =========================
    public function changePassword(Request $request)
    {
        $nik  = session('nik');
        $user = $nik ? User::where('nik', $nik)->firstOrFail() : $request->user();
        
        if ($request->isMethod('get')) {
            return view('user.index', [
                'title'    => 'My Profile',
                'user'     => $user,
                'is_admin' => (int) ($user->role_id ?? 0) === 1,
            ]);
        }
        // ambil user pakai sesi nik, sama seperti CI
        // dd($request->all());

        $data = $request->validate([
            'currentpassword' => ['required', 'string'],
            'password1'       => ['required', 'string', 'min:3', 'same:password2'],
            'password2'       => ['required', 'string', 'min:3', 'same:password1'],
        ]);

        if (! Hash::check($data['currentpassword'], $user->password)) {
            return back()->with('message', '<div class="alert alert-danger" role="alert">Wrong current password!</div>');
        }

        if ($data['currentpassword'] === $data['password1']) {
            return back()->with('message', '<div class="alert alert-danger" role="alert">New password cannot be the same with the current password!</div>');
        }

        $user->password     = Hash::make($data['password1']);
        $user->date_updated = time();
        $user->save();

        return back()->with('message', '<div class="alert alert-success" role="alert">Change password updated successfully!</div>');
    }

    // =========================
    // Manage User (view)
    // =========================
    public function manageUser(Request $request)
    {
        $nik   = session('nik');
        $user  = $nik ? User::where('nik', $nik)->first() : $request->user();
        $drole = UserRole::orderBy('id')->get();

        return view('user.manage', [
            'title' => 'User Management',
            'user'  => $user,
            'drole' => $drole,
        ]);
    }

    // =========================
    // AJAX: DataTables list
    // =========================
    public function ajaxListUser(Request $request)
    {
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value');

        $base = User::query()
            ->leftJoin('user_role as ur', 'user.role_id', '=', 'ur.id')
            ->select('user.*', 'ur.role as role');

        // filter pencarian global
        if (! empty($search)) {
            $base->where(function ($q) use ($search) {
                $q->where('user.nik', 'like', "%{$search}%")
                    ->orWhere('user.unit', 'like', "%{$search}%")
                    ->orWhere('user.name', 'like', "%{$search}%")
                    ->orWhere('user.no_telp', 'like', "%{$search}%")
                    ->orWhere('user.department', 'like', "%{$search}%")
                    ->orWhere('user.bagian', 'like', "%{$search}%")
                    ->orWhere('user.jabatan', 'like', "%{$search}%")
                    ->orWhere('user.email', 'like', "%{$search}%")
                    ->orWhere('ur.role', 'like', "%{$search}%");
            });
        }

        // total & filtered
        $recordsTotal    = User::count();
        $recordsFiltered = (clone $base)->count();

        // ordering (optional: mapping kolom DataTables -> kolom DB)
        $columns = [
            0 => 'user.nik',
            1 => 'user.unit',
            2 => 'user.name',
            3 => 'user.no_telp',
            4 => 'user.department',
            5 => 'user.bagian',
            6 => 'user.jabatan',
            7 => 'user.email',
            8 => 'ur.role',
            9 => 'user.is_active',
        ];
        $orderColIdx = (int) data_get($request->input('order'), '0.column', 0);
        $orderDir    = data_get($request->input('order'), '0.dir', 'asc');
        $orderCol    = $columns[$orderColIdx] ?? 'user.id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        // format baris seperti CI
        $data = [];
        foreach ($rows as $u) {
            $data[] = [
                $u->nik,
                $u->unit,
                $u->name,
                $u->no_telp,
                $u->department,
                $u->bagian,
                $u->jabatan,
                $u->email,
                $u->role,
                $u->is_active == 1 ? 'Activated' : 'Not Activated',
                // action HTML sama seperti CI (fungsi JS edit_user/delete_user tetap dipakai)
                '<a class="btn btn-sm btn-primary m-1 py-0" href="javascript:void(0)" title="Edit" onclick="edit_user(\'' . $u->id . '\')">
                    <i class="glyphicon glyphicon-pencil"></i> Edit
                 </a>
                 <a class="btn btn-sm btn-danger m-1 py-0" href="javascript:void(0)" title="Hapus" onclick="delete_user(\'' . $u->id . '\')">
                    <i class="glyphicon glyphicon-trash"></i> Delete
                 </a>',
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
    // AJAX: Add user
    // =========================
    public function ajaxAddUser(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'no_telp'    => ['required', 'string', 'max:255'],
            'nik'        => ['required', 'string', 'max:128'],
            'role_id'    => ['required', 'integer'],
            'is_active'  => ['required', 'integer'],
            'email'      => ['required', 'email', 'max:128', 'unique:user,email'], // table 'user', bukan 'users'
            'password'   => ['required', 'string', 'min:3'],
            'department' => ['nullable', 'string', 'max:255'],
            'bagian'     => ['nullable', 'string', 'max:255'],
            'jabatan'    => ['nullable', 'string', 'max:255'],
        ], [
            'email.unique' => 'This email has already registered!',
            'password.min' => 'password too short!',
        ]);

        $user               = new User();
        $user->name         = $data['name'];
        $user->email        = $data['email'];
        $user->password     = Hash::make($data['password']);
        $user->image        = 'default.jpg';
        $user->role_id      = (int) $data['role_id'];
        $user->is_active    = (int) $data['is_active'];
        $user->no_telp      = $data['no_telp'];
        $user->nik          = $data['nik'];
        $user->department   = $data['department'] ?? null;
        $user->bagian       = $data['bagian'] ?? null;
        $user->jabatan      = $data['jabatan'] ?? null;
        $user->date_created = time();
        $user->save();

        return response()->json(['status' => true]);
    }

    // =========================
    // AJAX: Edit (get by id)
    // =========================
    public function ajaxEditUser($id)
    {
        $data = User::findOrFail($id);
        return response()->json($data);
    }

    // =========================
    // AJAX: Update user
    // =========================
    public function ajaxUpdateUser(Request $request)
    {
        $id   = $request->input('id');
        $user = User::findOrFail($id);

        $rules = [
            'name'       => ['required', 'string', 'max:255'],
            'role_id'    => ['required', 'integer'],
            'is_active'  => ['required', 'integer'],
            'no_telp'    => ['nullable', 'string', 'max:255'],
            'nik'        => ['required', 'string', 'max:128'],
            'department' => ['nullable', 'string', 'max:255'],
            'bagian'     => ['nullable', 'string', 'max:255'],
            'jabatan'    => ['nullable', 'string', 'max:255'],
            'uppassword' => ['nullable', 'string', 'min:3'],
        ];
        $messages = ['uppassword.min' => 'password too short!'];
        $data     = $request->validate($rules, $messages);

        if (! empty($data['uppassword'])) {
            $user->password = Hash::make($data['uppassword']);
        }

        $user->name         = $data['name'];
        $user->role_id      = (int) $data['role_id'];
        $user->is_active    = (int) $data['is_active'];
        $user->no_telp      = $data['no_telp'] ?? null;
        $user->nik          = $data['nik'];
        $user->department   = $data['department'] ?? null;
        $user->bagian       = $data['bagian'] ?? null;
        $user->jabatan      = $data['jabatan'] ?? null;
        $user->date_updated = time();
        $user->save();

        return response()->json(['status' => true]);
    }

    // =========================
    // AJAX: Delete user
    // =========================
    public function ajaxDeleteUser($id)
    {
        $user = User::findOrFail($id);

        // hapus foto jika bukan default.jpg
        if ($user->image && $user->image !== 'default.jpg') {
            @unlink(public_path('assets/img/profile/' . $user->image));
        }

        $user->delete();
        return response()->json(['status' => true]);
    }
}

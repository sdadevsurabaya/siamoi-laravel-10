<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User,UserRole;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = User::query()->with('role');
        if ($search = $request->get('q')) {
            $q->where(function($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")->orWhere('email','like', "%{$search}%");
            });
        }
        return $q->paginate($request->integer('per_page', 15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|min:6',
            'role_id' => 'nullable|integer|exists:user_role,id',
            'is_active' => 'nullable|in:0,1'
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        return response()->json($user, 201);
    }

    public function show(User $user)
    {
        return $user->load('role');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes','email', Rule::unique('user','email')->ignore($user->id)],
            'role_id' => 'sometimes|integer|exists:user_role,id',
            'is_active' => 'sometimes|in:0,1'
        ]);
        $user->update($data);
        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->noContent();
    }

}

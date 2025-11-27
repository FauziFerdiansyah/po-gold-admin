<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
 

class UsersController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('id','desc')->get();
        $roles = Role::orderBy('name')->get();
        return view('users.index', compact('users', 'roles'));
    }

    public function show(User $user)
    {
        $user->load('role');
        return view('users.show', compact('user'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/',
                'confirmed'
            ],
            'role_id' => 'nullable|exists:roles,id',
        ], [
            'password.regex' => 'Password harus mengandung angka dan simbol.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'users.create',
            'payload' => json_encode(['target_user_id' => $user->id]),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        \App\Jobs\LogActivity::dispatch(auth()->id(), 'users.create_heavy', [
            'ip' => $request->ip(),
            'ua' => (string) $request->userAgent(),
            'target_user_id' => $user->id,
        ]);

        return redirect()->route('users.index')->with('success', 'User created');
    }

    public function edit(User $user)
    {
        $user->load('role');
        $roles = Role::orderBy('name')->get();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,'.$user->id,
            'phone' => 'nullable|string|max:30',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'users.update',
            'payload' => json_encode(['target_user_id' => $user->id]),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        \App\Jobs\LogActivity::dispatch(auth()->id(), 'users.update_heavy', [
            'ip' => $request->ip(),
            'ua' => (string) $request->userAgent(),
            'target_user_id' => $user->id,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy(User $user)
    {
        $deletedId = $user->id;
        $user->delete();

        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'users.delete',
            'payload' => json_encode(['target_user_id' => $deletedId]),
            'ip_address' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        \App\Jobs\LogActivity::dispatch(auth()->id(), 'users.delete_heavy', [
            'ip' => request()->ip(),
            'ua' => (string) request()->userAgent(),
            'target_user_id' => $deletedId,
        ]);

        return redirect()->route('users.index')->with('info', 'User deleted');
    }
}

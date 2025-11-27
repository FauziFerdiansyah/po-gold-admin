<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 

class RolesController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->orderBy('id','desc')->get();
        return view('roles.index', compact('roles'));
    }

    public function show(Role $role)
    {
        $role->loadCount('users');
        return view('roles.show', compact('role'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'slug' => 'required|string|max:100|unique:roles,slug',
        ]);

        $role = Role::create($validated);

        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'roles.create',
            'payload' => json_encode(['target_role_id' => $role->id]),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        \App\Jobs\LogActivity::dispatch(auth()->id(), 'roles.create_heavy', [
            'ip' => $request->ip(),
            'ua' => (string) $request->userAgent(),
            'target_role_id' => $role->id,
        ]);

        return redirect()->route('roles.index')->with('success', 'Role created');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,'.$role->id,
            'slug' => 'required|string|max:100|unique:roles,slug,'.$role->id,
        ]);

        $role->update($validated);

        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'roles.update',
            'payload' => json_encode(['target_role_id' => $role->id]),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        \App\Jobs\LogActivity::dispatch(auth()->id(), 'roles.update_heavy', [
            'ip' => $request->ip(),
            'ua' => (string) $request->userAgent(),
            'target_role_id' => $role->id,
        ]);

        return redirect()->route('roles.index')->with('success', 'Role updated');
    }

    public function destroy(Role $role)
    {
        $deletedId = $role->id;
        $role->delete();

        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'roles.delete',
            'payload' => json_encode(['target_role_id' => $deletedId]),
            'ip_address' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
            'is_heavy' => false,
        ]);

        \App\Jobs\LogActivity::dispatch(auth()->id(), 'roles.delete_heavy', [
            'ip' => request()->ip(),
            'ua' => (string) request()->userAgent(),
            'target_role_id' => $deletedId,
        ]);

        return redirect()->route('roles.index')->with('info', 'Role deleted');
    }
}

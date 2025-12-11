<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


public function index(){
$roles = Role::with('permissions')->get();
$permissions = Permission::all();
return Inertia::render('Admin/Roles/Index', compact('roles','permissions'));
}


public function store(Request $r){
$r->validate(['name'=>'required|string|unique:roles,name']);
$role = Role::create(['name'=>$r->name]);
return back()->with('success','Role created');
}


public function syncPermissions(Request $r, Role $role){
$role->syncPermissions($r->permissions ?: []);
return back()->with('success','Permissions updated');
}


public function assignRoleToUser(Request $r){
$user = \\App\\Models\\User::findOrFail($r->user_id);
$user->syncRoles($r->roles ?: []);
if (in_array('admin', $r->roles ?? [])) $user->update(['is_admin'=>true]);
else $user->update(['is_admin'=>false]);
return back()->with('success','Roles assigned');
}

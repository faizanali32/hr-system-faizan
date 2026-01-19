<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        
        $this->middleware('permission:create role')->only('create');
        $this->middleware('permission:view role')->only('view');
        $this->middleware('permission:edit role')->only(['edit', 'update']);
        $this->middleware('permission:delete role')->only('delete');
    }
    public function create(){ 
        $permissions = Permission::all(); 
        return view('role.create',compact('permissions'));
    }
    public function store(Request $req)


{
    $req->validate([
        'name' => 'required|unique:roles,name',
    ]);

    $role = Role::create(['name' => $req->name, 'guard_name' => 'web']);

    // Ensure permissions exist before attaching
    if ($req->has('permissions')) {
        $permissions = Permission::whereIn('id', $req->permissions)->get();

        if ($permissions->count() != count($req->permissions)) {
            return back()->withErrors(['permissions' => 'One or more permissions do not exist.']);
        }

        $role->syncPermissions($permissions);
    }

    return redirect()->to('role/view')->with('success', 'Role added successfully.');
}

    
    public function view(){ 
        $return =Role ::with(['permissions'])->get(); 
        return view('role.view', compact('return'));
    }
    
    
    public function edit($id)
    { 
        $return =Role ::with('permissions')->findOrFail($id);
        $permissions = Permission::all();
        return view('role.edit', compact('return', 'permissions'));
    }



 public function update(Request $req, $id)
{
    $req->validate([
        'name' => 'required|unique:roles,name,' . $id,
    ]);

    $role = Role::findOrFail($id);
    $role->update(['name' => $req->name]);

    // Validate and attach permissions
    if ($req->has('permissions')) {
        $permissions = Permission::whereIn('id', $req->permissions)->get();

        if ($permissions->count() != count($req->permissions)) {
            return back()->withErrors(['permissions' => 'Invalid permissions selected.']);
        }

        $role->syncPermissions($permissions);
    } else {
        $role->syncPermissions([]); // Remove all if none selected
    }

    return redirect('role/view')->with('success', 'Role updated successfully.');
}


public function destroy($id)
{
    $data = Role::findOrFail($id); 
    $data->delete(); 
    return redirect()->to('role/view')->with('success', 'Role  deleted successfully.');;

    $data->save();
}
    
    
}


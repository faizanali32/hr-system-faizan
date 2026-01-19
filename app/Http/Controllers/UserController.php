<?php

namespace App\Http\Controllers;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;


class UserController extends Controller 
{
   

    public function __construct()
    {
        $this->middleware('auth'); 
        $this->middleware('permission:view user')->only('view');
        $this->middleware('permission:edit user')->only(['edit', 'update']);
        $this->middleware('permission:delete user')->only('destroy');
    }

    public function view()
    { 
        $users = User::with('roles')->get(); 
        $roles = Role::all();
        return view('users.view', compact('users', 'roles'));
    }
    


    public function edit($id)
    { 
        $user = User::findOrFail($id); // Fix variable name
        $roles = Role::all();
        $permission = Permission::all();
        
        return view('users.edit', compact('user', 'roles', 'permission')); // Fix 'user' instead of 'users'
    }


public function update(Request $request, $id)
{
    $request->validate([
        'roles' => 'nullable|array', // Ensure roles is an array
        'roles.*' => 'exists:roles,id', // Each role must exist in the roles table
    ]);

    $user = User::findOrFail($id);

    // Update user details
    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();

    // Convert role IDs to role names (only if roles exist)
    $roleNames = $request->roles ? Role::whereIn('id', $request->roles)->pluck('name')->toArray() : [];

    // Sync roles using role names
    $user->syncRoles($roleNames);

    return redirect()->to('users/view')->with('success', 'Roles updated successfully.');
}

    
    public function destroy($id)
{

    $user = User::findOrFail($id); // Find the employee by ID
    $user->delete(); // Delete the employee record
    return redirect()->to('users/view')->with('success', 'user is deleted successfully.');
    $data->save();
}

}

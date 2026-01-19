<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create permission')->only('create');
        $this->middleware('permission:view permission')->only('view');
        $this->middleware('permission:edit permission')->only(['edit', 'update']);
        $this->middleware('permission:delete permission')->only('delete');
    }

    public function create(){ 
        return view('permissions.create');
    }

    public function store(Request $req)
    {
       
       
        $req->validate([
            'name' => 'required|unique:permissions,name', // Correct column name
        ], [
            'name.unique' => '** This permission already exists. Please choose a different name.',
        ]);
        

    
        // Store the permission
        $data = new Permission();
        $data->name = $req->name;
        $data->guard_name = 'web'; 
        $data->save();
    
        return redirect()->to('permissions/view')->with('success', 'Permission is added successfully.');
    }
    

    public function view(){ 
        $return= Permission::get();
        return view('permissions.view', compact('return'));
    }
    
    
    public function edit($id){ 
        $return= Permission::findOrFail($id);
        return view('permissions.edit', compact('return'));
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'name' => 'required|unique:permissions,name', // Correct column name
        ], [
            'name.unique' => '** This permission already exists. Please choose a different name.',
        ]);
        
        $data = Permission::findOrFail($id);
    
        $data->name=$req->name;
        $data->save();
    
       
        return redirect()->to('permissions/view')->with('success', 'Permission is updated successfully.');;
    }
    


    public function destroy($id)
    {
        $data = Permission::findOrFail($id); 
        $data->delete(); 
        return redirect()->to('permissions/view')->with('success', 'Permission is deleted successfully.');;
    
        $data->save();
    }
}

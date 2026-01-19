<?php

namespace App\Http\Controllers;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create department')->only('create');
        $this->middleware('permission:view department')->only('view');
        $this->middleware('permission:edit department')->only(['edit', 'update']);
        $this->middleware('permission:delete department')->only('destroy');
    }

    public function create(){ 
        return view('department.create');
    }
    
    public function store(Request $req)
    {
       
    
       $data= new Department();
       $data->department_name=$req->department_name;
       $data->save();
    
       return redirect()->to('department/view')->with('success', 'Department is added  successfully.');
    
    }

    public function view(){ 
        $return= Department::get()->sortBy('department_name');
        return view('department.view', compact('return'));
    }

    public function edit($id){ 
        $return= Department::findOrFail($id);
        return view('department.edit', compact('return'));
    }


    public function update(Request $req, $id)
{
    
    $data = Department::findOrFail($id);

    $data->department_name=$req->department_name;
    $data->save();

    return redirect()->to('department/view')->with('success', 'Department is updated successfully.');
}


public function destroy($id)
{
    $employee = Department::findOrFail($id); // Find the employee by ID
    $employee->delete(); // Delete the employee record
    return redirect()->to('department/view')->with('success', 'Department is deleted successfully.');

    $data->save();
}
}

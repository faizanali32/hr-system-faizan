<?php

namespace App\Http\Controllers;

use App\Models\Employment;
use Illuminate\Http\Request;

class EmploymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create employment_type')->only('create');
        $this->middleware('permission:view employment_type')->only('view');
        $this->middleware('permission:edit employment_type')->only(['edit', 'update']);
        $this->middleware('permission:delete employment_type')->only('destroy');
    }

    public function create(){ 
        return view('employment_type.create');
    }
    
    public function store(Request $req)
    {
       
    
       $data= new Employment();
       $data->employment_type=$req->employment_type;
       $data->save();
    
       return redirect()->to('employment_type/view')->with('success', 'Employment_type created successfully.');
    
    }

    public function view(){ 
        $return= Employment::get()->sortBy('employment_type');
        return view('employment_type.view', compact('return'));
    }

    public function edit($id){ 
        $return= Employment::findOrFail($id);
        return view('employment_type.edit', compact('return'));
    }


    public function update(Request $req, $id)
{
    
    $data = Employment::findOrFail($id);

    $data->employment_type=$req->employment_type;
    $data->save();

    return redirect()->to('employment_type/view')->with('success', 'Employment_type updated successfully.');
}


public function destroy($id)
{
    $employee = Employment::findOrFail($id); // Find the employee by ID
    $employee->delete(); // Delete the employee record
    return redirect()->to('employment_type/view')->with('success', 'Employment_type deleted successfully.');

    $data->save();
}
}

<?php

namespace App\Http\Controllers;

use App\Models\Leavetype;
use Illuminate\Http\Request;

class LeavetypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create leave_type')->only('create');
        $this->middleware('permission:edit leave_type')->only(['edit', 'update']);
        $this->middleware('permission:delete leave_type')->only('destroy');
    }

    public function create(){ 
        return view('leavetype.create');
    }
    
    public function store(Request $req)
    {
       
    
       $data= new Leavetype();
       $data->leave_type=$req->leave_type;
       $data->save();
    
       return redirect()->to('leavetype/view')->with('success', 'Leave_type created successfully.');
    
    }

    
    public function view(){ 
        $return= Leavetype::get()->sortBy('leave_type');
        return view('leavetype.view', compact('return'));
    }

    
    public function edit($id){ 
        $return= Leavetype::findOrFail($id);
        return view('leavetype.edit', compact('return'));
    }


    public function update(Request $req, $id)
{
    
    $data = Leavetype::findOrFail($id);

    $data->leave_type=$req->leave_type;
    $data->save();

    return redirect()->to('leavetype/view')->with('success', 'leave_type updated successfully.');
}


public function destroy($id)
{
    $employee = Leavetype::findOrFail($id); // Find the employee by ID
    $employee->delete(); // Delete the employee record
    return redirect()->to('leavetype/view')->with('success', 'leave_type deleted successfully.');

    $data->save();
}
}

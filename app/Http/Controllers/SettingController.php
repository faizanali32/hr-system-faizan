<?php

namespace App\Http\Controllers;
use App\Models\Designation;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create designation')->only('create');
        $this->middleware('permission:view designation')->only('view');
        $this->middleware('permission:edit designation')->only(['edit', 'update']);
        $this->middleware('permission:delete designation')->only('destroy');
    }

    public function create(){ 
        return view('designation.create');
    }
    
    public function store(Request $req)
    {
        $req->validate([
            'jobtitile' => [
                'required',
                'regex:"^[A-Z][a-z]+(\s[A-Z][a-z]+)*$"', 
                'min:4',
                'max:50',
            ],
        ], [
            'jobtitle.required' => 'The job title is required.',
            'jobtitle.regex' => 'The job title must start with a capital letter and contain only letters.',
            'jobtitle.min' => 'The job title must be at least 4 characters.',
            'jobtitle.max' => 'The job title cannot exceed 50 characters.',
        ]);
    
       $data= new Designation();
       $data->jobtitle=$req->jobtitile;
       $data->save();
    
       return redirect()->to('designation/view')->with('success', 'Designation created successfully.');
    
    }

   
    

    public function view(){ 
        $return= Designation::get()->sortBy('jobtitle');
        return view('designation.view', compact('return'));
    }
    

    public function edit($id){ 
        $return= Designation::findOrFail($id);
        return view('designation.edit', compact('return'));
    }


    public function update(Request $req, $id)
{
    
    $data = Designation::findOrFail($id);

    $data->jobtitle=$req->jobtitile;
    $data->save();

    return redirect()->route('designation.view')->with('success', 'Designation updated successfully.');
}


public function destroy($id)
{
    $employee = Designation::findOrFail($id); // Find the employee by ID
    $employee->delete(); // Delete the employee record
    return redirect()->to('designation/view')->with('success', 'Designation deleted successfully.');

    $data->save();
}

}

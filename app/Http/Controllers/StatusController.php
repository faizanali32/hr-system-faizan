<?php

namespace App\Http\Controllers;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create status')->only('create');
        $this->middleware('permission:view status')->only('view');
        $this->middleware('permission:edit status')->only(['edit', 'update']);
        $this->middleware('permission:delete status')->only('destroy');
    }

    public function create(){ 
        return view('status.create');
    }

    public function store(Request $req)
    {
    
       $data= new Status();
       $data->statusname=$req->statusname;
       $data->save();
    
       return redirect()->to('status/view')->with('success', 'Status added successfully.');
    
    }

    public function view(){ 
        $return= Status::get();
        return view('status.view', compact('return'));
    }
    
    
    public function edit($id){ 
        $return= Status::findOrFail($id);
        return view('status.edit', compact('return'));
    }

    public function update(Request $req, $id)
    {
        
        $data = Status::findOrFail($id);
    
        $data->statusname=$req->statusname;
        $data->save();
    
       
        return redirect()->to('status/view')->with('success', 'status updated successfully.');;
    }
    


    public function destroy($id)
    {
        $data = Status::findOrFail($id); // Find the employee by ID
        $data->delete(); // Delete the employee record
        return redirect()->to('status/view')->with('success', 'status deleted successfully.');;
    
        $data->save();
    }
    
}

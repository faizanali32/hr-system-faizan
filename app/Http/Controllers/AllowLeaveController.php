<?php

namespace App\Http\Controllers;
use App\Models\AllowLeave;
use Illuminate\Http\Request;

class AllowLeaveController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create allow_leave')->only('create');
        $this->middleware('permission:edit allow_leave')->only('edit');
        $this->middleware('permission:delete allow_leave')->only('destroy');
    }

    public function create(){ 
        return view('allowleave.create');
    }

    public function store(Request $req)
    {
    
       $data= new AllowLeave();
       $data->allow_leave=$req->allow_leave;
       $data->save();
    
       return redirect()->to('allowleave/view')->with('success', 'Number of leaves that are allowed has beeen added successfully.');
    
    }

    public function view(){ 
        $return= AllowLeave::get();
        return view('allowleave.view', compact('return'));
    }
    
    public function edit($id){ 
        $return= AllowLeave::findOrFail($id);
        return view('allowleave.edit', compact('return'));
    }

    public function update(Request $req, $id)
{
    $data = AllowLeave::findOrFail($id);

    // Assign the correct field name
    $data->allow_leave = $req->allowed_leave; 
    $data->save();

    return redirect()->to('allowleave/view')->with('success', 'Number of allowed leaves updated successfully.');
}

    


    public function destroy($id)
    {
        $data = AllowLeave::findOrFail($id); 
        $data->delete(); 
        return redirect()->to('allowleave/view')->with('success', 'Number of Allowed_leaves are deleted successfully.');;
    
        $data->save();
    }
   

}

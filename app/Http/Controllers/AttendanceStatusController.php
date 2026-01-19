<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceStatus;

class AttendanceStatusController extends Controller
{
    public function __construct()

    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller

        $this->middleware('permission:create attendance_status')->only(['create', 'store']);
        $this->middleware('permission:view attendance_status')->only(['view']);
        $this->middleware('permission:edit attendance_status')->only(['edit', 'update']);
        $this->middleware('permission:delete attendance_status')->only(['destroy']);
        
    }

    public function create(){ 
        return view('attendancestatus.create');
    }

    public function store(Request $req)
    {
    
       $data= new AttendanceStatus();
       $data->attendance_status=$req->attendance_status;
       $data->save();
    
       return redirect()->to('attendancestatus/view')->with('success', 'Status added successfully.');
    
    }

    public function view(){ 
        $return= AttendanceStatus::get();
        return view('attendancestatus.view', compact('return'));
    }
    
    
    public function edit($id){ 
        $return= AttendanceStatus::findOrFail($id);
        return view('attendancestatus.edit', compact('return'));
    }

    public function update(Request $req, $id)
    {
        
        $data = AttendanceStatus::findOrFail($id);
    
        $data->attendance_status=$req->attendance_status;
        $data->save();
    
       
        return redirect()->to('attendancestatus/view')->with('success', 'status updated successfully.');;
    }
    


    public function destroy($id)
    {
        $data = AttendanceStatus::findOrFail($id); 
        $data->delete(); 
        return redirect()->to('attendancestatus/view')->with('success', 'status deleted successfully.');;
    
        $data->save();
    }

}



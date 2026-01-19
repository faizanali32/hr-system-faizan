<?php

namespace App\Http\Controllers;
use App\Models\Designation;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
    }

    public function create(){ 
        $designations = Designation::all();
        return view('job.create', compact('designations'));
    }

    public function store(Request $req)
    {
       

    $data = new Job();
    $data->designation_id = $req->designation_id;
    $data->description = $req->description;
    $data->required_experience = $req->required_experience;
    $data->salary = $req->salary;
    $data->posted_date = $req->posted_date;
    $data->status = $req->status;
    $data->save();

       return redirect()->to('jobs/view')->with('success', 'Job is applied  successfully.');;
}

public function view()
{
    
    $return = Job::with(['designation'])->get();
    return view('job.view', compact('return'));
}


public function edit($id){ 
    $return= Job::findOrFail($id);
    $designations=Designation::all();
    return view('job.edit', compact('return','designations'));
}


 
public function update(Request $req, $id)
    
{
    $data = Job::findOrFail($id);
    $data->designation_id = $req->designation_id;
    $data->description = $req->description;
    $data->required_experience = $req->required_experience;
    $data->salary = $req->salary;
    $data->posted_date = $req->posted_date;
    $data->status = $req->status;
    
    $data->save();

    return redirect()->to('jobs/view')->with('success', 'Job is updated successfully.');
}

public function destroy($id)
{
$job = Job::findOrFail($id); 
$job->delete(); 
return redirect()->to('jobs/view')->with('success', 'Job is deleted successfully.');;

$data->save();
}

}

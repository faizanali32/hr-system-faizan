<?php

namespace App\Http\Controllers;
use App\Models\Jobapplication;
use App\Models\Job;
use Illuminate\Http\Request;
use Carbon\Carbon;
class JobapplicationController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
    }

    public function create(){ 
        $jobs = Job::all();
        return view('jobapplication.create', compact('jobs'));
    }
    public function store(Request $req)
    {
  
        $req->validate([
            'job_id' => 'required|exists:jobs,id',
            'applicant_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'experience_level' => 'required|integer|min:0',
            'expected_salary' => 'required|numeric|min:0',
            'cover_letter' => 'required|string',
            'resume_file' => 'required|mimes:pdf,doc,docx|max:2048', 
        ]);
    
        $data = new Jobapplication();
        $data->job_id = $req->job_id;
        $data->applicant_name = $req->applicant_name;
        $data->email = $req->email;
        $data->phone = $req->phone;
        $data->experience_level = $req->experience_level;
        $data->expected_salary = $req->expected_salary;
        $data->cover_letter = $req->cover_letter; 
        $data->status = 'pending'; 
    
        if ($req->hasFile('resume_file')) {
            $resumePath = $req->file('resume_file')->store('resumes', 'public'); 
            $data->resume = $resumePath;
        }
    
        $data->save();
    
        return redirect()->to('jobapplication/view')->with('success', 'Job application submitted successfully.');
    }
    
    
public function view()
{
    
    $return = Jobapplication::with(['job'])->get();
    return view('jobapplication.view', compact('return'));
}

}
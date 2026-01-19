<?php

namespace App\Http\Controllers;
use App\Models\DeductionType;
use App\Models\Deduction;
use App\Models\Salary;
use Illuminate\Http\Request;

class DeductionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:assign_deduction')->only('create');
        $this->middleware('permission:delete_deduction')->only('destroy');
    }

    public function create($salary_id)
    {
        $deduction_types = DeductionType::all(); 
        $deductions = Deduction::where('salary_id', $salary_id)->get(); 
        return view('deduction.create', compact('deduction_types','salary_id','deductions'));
    }

    public function store(Request $req) {
        $req->validate([
        
            'deduction_type_id' => 'required',
            'deduction' => 'required',
            'reason' => 'required',
      
        ]);

             
             $data = new Deduction();
            $data->salary_id = $req->salary_id;
             $data->deduction_type_id = $req->deduction_type_id;
             $data->deduction = $req->deduction;
             $data->reason = $req->reason;
       
             $data->save();
         
             return redirect()->to('salary/view')->with('success', 'Deductions added  successfully.');
              

}

public function destroy($id)
{
    
    $data = Deduction::findOrFail($id); 
    $data->delete(); 

    return redirect()->to('salary/view')->with('success', 'Deduction deleted successfully.');
}

}

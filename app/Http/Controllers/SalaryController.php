<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;
use App\Models\Applyleave;
use App\Models\Bonus;
use App\Models\BonusType;
use App\Models\Deduction;
use App\Models\DeductionType;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:generate_salary')->only('salarygenerate');
    }
    

    public function salarygenerate(Request $req)
    {
        $employees = Employee::whereHas('status', function ($query) {
            $query->where('statusname', '!=', 'Terminate');
        })->get();
    
        $skippedEmployees = []; 
    
        foreach ($employees as $employee) {
          
            $existingSalary = Salary::where('employee_id', $employee->id)
                                    ->whereMonth('date', now()->month)  
                                    ->whereYear('date', now()->year)  
                                    ->first();
    
            if ($existingSalary) {
           
                $skippedEmployees[] = $employee->firstname . ' ' . $employee->lastname;
                continue;
            }
    
           
            $unpaidLeavesCount = Applyleave::where('employee_id', $employee->id)
                                           ->where('paid', 'no')
                                           ->count();
    
            
            $data = new Salary();
            $data->employee_id = $employee->id; 
            $data->basic_salary = $employee->salary;  
           
            $data->unpaid_leave = $unpaidLeavesCount;  
            $data->date = now();  
    
            
    
            $data->save();  // Save the salary record
        }
    
       
        if (!empty($skippedEmployees)) {
            $message = "Salary already generated for: " . implode(", ", $skippedEmployees). "in this month";
        } else {
            $message = "Salary generated for all eligible employees.";
        }
    
        return redirect()->back()->with('message', $message);  
    }

  


    public function view()
    {
        $return = Salary::with(['employee', 'bonuses', 'deductions'])->get();
    
        foreach ($return as $view) {
           
            $totalBonuses = $view->bonuses->sum('bonus');
    
           
            $totalDeductions = $view->deductions->sum('deduction');
    
          
            $view->net_payable = $view->basic_salary + $totalBonuses - $totalDeductions;
        }
        
        return view('salary.view', compact('return'));
    }
    
    public function slip($id)
    {
      
        $return = Salary::with('employee', 'bonuses', 'deductions')->findOrFail($id);
       
      $bonus_type=BonusType::get();
     $deduction_type=DeductionType::get();
    
        return view('salary.slip', compact('return','bonus_type','deduction_type'));
    }
    
}

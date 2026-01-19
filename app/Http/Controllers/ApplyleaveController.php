<?php

namespace App\Http\Controllers;

use App\Models\Leavetype;
use App\Models\Applyleave;
use App\Models\Employee;
use App\Models\AllowLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ApplyleaveController extends Controller
{
 
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create apply_leave')->only(['create']);
        $this->middleware('permission:view leave_status')->only(['status']);
        $this->middleware('permission:create unpaid_leavestore')->only(['unpaidleavestore']);
        // Apply middleware to the correct methods
        $this->middleware('permission:approve_leave')->only('leaveapprove');
        $this->middleware('permission:deny_leave')->only('leavedeny');
    
        // Optional: Protect view page as well
        $this->middleware('permission:approve_leave')->only('view');
    }
    

    public function create(){ 
        $employees = Employee::all();
        $leavetypes = Leavetype::all();
        return view('applyleave.create', compact('leavetypes','employees'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date'
        ], [
            'to_date.after_or_equal' => 'The end date must be the same or after the start date.',
        ]);
    
        $total_leaves_allowed = AllowLeave::value('allow_leave');
    
        $startdate = Carbon::parse($req->from_date);
        $enddate = Carbon::parse($req->to_date);
    
        if ($startdate->format('Y-m') !== $enddate->format('Y-m')) {
            return redirect()->to('applyleave/create')->with('error', 'Leave request cannot span across multiple months');
        }
    
        $appliedMonth = $startdate->month;
        $appliedYear = $startdate->year;
    
        // Check if employee has any pending or approved leave for the same period
        $existingLeave = Applyleave::where('employee_id', $req->employee_id)
            ->where(function ($query) use ($appliedYear, $appliedMonth) {
                $query->whereYear('from_date', $appliedYear)
                    ->whereMonth('from_date', $appliedMonth)
                    ->orWhere(function ($query) use ($appliedYear, $appliedMonth) {
                        $query->whereYear('to_date', $appliedYear)
                            ->whereMonth('to_date', $appliedMonth);
                    });
            })
            ->whereIn('leave_status', ['pending']) 
            ->exists();
    
        if ($existingLeave) {
            return redirect()->to('applyleave/create')->with('error', 'You already have a pending or approved leave for this period.');
        }
    
        // Check for existing leaves in the same month
        $existingLeaves = Applyleave::where('employee_id', $req->employee_id)
            ->whereYear('from_date', $appliedYear)
            ->whereMonth('from_date', $appliedMonth)
            ->orWhere(function ($query) use ($req, $appliedYear, $appliedMonth) {
                $query->where('employee_id', $req->employee_id)
                    ->whereYear('to_date', $appliedYear)
                    ->whereMonth('to_date', $appliedMonth);
            })
            ->where('leave_status', 'approved') // Only count approved leaves
            ->count();
    
   

            if ($existingLeaves >= $total_leaves_allowed) {
                return redirect()->back()->with([
                    'leave_details' => $req->only('employee_id', 'leavetype_id', 'from_date', 'to_date', 'reason'),
                    'warning' => 'You are about to apply for the third leave in this month. This will be marked as unpaid leave.'
                ]);
            }
            
        
        
    
        $data = new Applyleave();
        $data->employee_id = $req->employee_id;
        $data->leavetype_id = $req->leavetype_id;
        $data->from_date = $req->from_date;
        $data->to_date = $req->to_date;
        $data->reason = $req->reason;
        $data->leave_status = 'pending'; 
        $data->paid ='Yes'; // If unpaid leave is confirmed, mark it as 'no'
        $data->save();
    
        return redirect()->to('applyleave/create')->with('success', 'Your leave has been applied successfully.');
    }
    

public function view()
{
    
    $return = Applyleave::with(['leavetype','employee'])
    ->where('leave_status','pending')
    ->get();
    return view('applyleave.view', compact('return'));
}

public function edit($id){ 
    $return= Applyleave::findOrFail($id);
    $leavetypes=Leavetype::all();
    return view('applyleave.edit', compact('return','leavetypes'));
}


 
public function update(Request $req, $id)
    
{
    $data = Applyleave::findOrFail($id);
    $data->leavetype_id = $req->leavetype_id;
    $data->leave_date = $req->leave_date;
    $data->reason = $req->reason;
    $data->leave_status = $req->leave_status;
    
    $data->save();

    return redirect()->to('applyleave/view')->with('success', 'Leave is updated successfully.');
}

public function destroy($id)
{
$applyleave = Applyleave::findOrFail($id); 
$applyleave->delete(); 
return redirect()->to('applyleave/view')->with('success', 'Leave is deleted successfully.');

$data->save();
}



public function status()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Check if the user has the right role
    if ($user->hasRole('Admin') || $user->hasRole('Manager')) {
        // Admins and managers can view all leaves
        $return = Applyleave::with(['leavetype', 'employee'])->get();
    } elseif ($user->employee) {
        // Regular employee can only see their own leaves
        $employeeId = $user->employee->id;

        $return = Applyleave::with(['leavetype', 'employee'])
            ->where('employee_id', $employeeId)
            ->get();
    } else {
        // No employee relationship found
        return redirect()->back()->with('error', 'Employee record not found.');
    }

    return view('applyleave.leavestatus', compact('return'));
}

public function leaveapprove(Request $req)
{
    $id=$req->id;
    $applyleave = Applyleave::findOrFail($id); 
$applyleave->leave_status='approved';
$applyleave->save();
return redirect()->to('applyleave/view')->with('success', 'Approved leave.');
}

public function leavedeny(Request $req){
    $id=$req->id;
    $applyleave = Applyleave::findOrFail($id); 
    $applyleave->leave_status='denied';
    $applyleave->save();
    return redirect()->to('applyleave/view')->with('Success', ' leave has been rejected.');

}


public function unpaidleavestore(Request $req){
  $req->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date'
        ], [
            'to_date.after_or_equal' => 'The end date must be the same or after the start date.',
        ]);

    
        $startdate = Carbon::parse($req->from_date);
        $enddate = Carbon::parse($req->to_date);
    
        if ($startdate->format('Y-m') !== $enddate->format('Y-m')) {
            return redirect()->to('applyleave/create')->with('error', 'Leave request cannot span across multiple months');
        }
    
        $appliedMonth = $startdate->month;
        $appliedYear = $startdate->year;
    
        // Check if employee has any pending or approved leave for the same period
        $existingLeave = Applyleave::where('employee_id', $req->employee_id)
            ->where(function ($query) use ($appliedYear, $appliedMonth) {
                $query->whereYear('from_date', $appliedYear)
                    ->whereMonth('from_date', $appliedMonth)
                    ->orWhere(function ($query) use ($appliedYear, $appliedMonth) {
                        $query->whereYear('to_date', $appliedYear)
                            ->whereMonth('to_date', $appliedMonth);
                    });
            })
            ->whereIn('leave_status', ['pending']) 
            ->exists();
    
        if ($existingLeave) {
            return redirect()->to('applyleave/create')->with('error', 'You already have a pending or approved leave for this period.');
        }
    
    
            
        
        
    
        $data = new Applyleave();
        $data->employee_id = $req->employee_id;
        $data->leavetype_id = $req->leavetype_id;
        $data->from_date = $req->from_date;
        $data->to_date = $req->to_date;
        $data->reason = $req->reason;
        $data->leave_status = 'pending'; 
        $data->paid = 'No'; // If unpaid leave is conoirmed, mark it as 'no'
        $data->save();
    
        return redirect()->to('applyleave/create')->with('success', 'Your leave has been applied successfully.');
    }
    

}
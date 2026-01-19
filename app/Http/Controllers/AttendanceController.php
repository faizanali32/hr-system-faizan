<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\AttendanceStatus;
use App\Models\Attendance;
use App\Models\OfficeTiming;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
    
        $this->middleware('permission:create attendance')->only(['create']);
        $this->middleware('permission:view attendance')->only(['view']);
        $this->middleware('permission:edit attendance')->only(['edit', 'update']);
        $this->middleware('permission:delete attendance')->only(['destroy']);
    }
    
    public function create()
    {
        $employees = Employee::all(); 
        $attendancestatuses = AttendanceStatus::all();
        return view('attendance.create', compact('employees', 'attendancestatuses'));
    }
    public function store(Request $req) {
        $req->validate([
            'employee_id' => 'required',
            'time_in' => 'required',
            'time_out' => 'required',
            'attendancestatus_id' => 'required',
        ]);
    
        $date = $req->date ?? now()->format('Y-m-d');
    
        // Check if attendance already exists for the employee on this date
        if (Attendance::where('employee_id', $req->employee_id)->whereDate('date', $date)->exists()) {
            return redirect()->to('attendance/view')->with('error', 'Attendance already marked for today.');
        }
    
        // Fetch office timings
        $officeTiming = Officetiming::first();
        if (!$officeTiming) {
            return redirect()->back()->with('error', 'Office timings not set.');
        }
    
        // Convert times to Carbon
        $time_in = Carbon::parse($req->time_in);
        $time_out = Carbon::parse($req->time_out);
        $office_entry = Carbon::parse($officeTiming->entry_time);  // Expected entry time
        $working_hours = Carbon::parse($officeTiming->working_hours);  // Office working hours
    
        // Ensure time_in is always earlier than time_out
        if ($time_in->gt($time_out)) {
            // Swap time_in and time_out if time_in is later than time_out
            $temp = $time_in;
            $time_in = $time_out;
            $time_out = $temp;
        }
    
        // Calculate total work time in seconds (difference between time_in and time_out)
        $total_work_seconds = $time_in->diffInSeconds($time_out);
        $total_worktime = gmdate('H:i:s', $total_work_seconds);
    
        // Convert working hours to seconds
        $working_hours_seconds = abs($working_hours->diffInSeconds('00:00:00'));
    
        if ($total_work_seconds < $working_hours_seconds) {
            $delay_seconds = $working_hours_seconds - $total_work_seconds; 
        } else {
            $delay_seconds = 0; 
        }
    
        // Format delay in H:i:s format
        $delay = gmdate('H:i:s', $delay_seconds);
    
        
    
        // Calculate extra time (if worked more than required)
        $extra_seconds = max(0, $total_work_seconds - $working_hours_seconds);
    
        // Format the extra work time in H:i:s format
        $extra_worktime = gmdate('H:i:s', $extra_seconds);
    
        // Save attendance
        $data = new Attendance();
        $data->employee_id = $req->employee_id;
        $data->attendancestatus_id = $req->attendancestatus_id;
        $data->time_in = $req->time_in;
        $data->time_out = $req->time_out;
        $data->date = $date;
        $data->total_worktime = $total_worktime;
        $data->delay = $delay;
        $data->extra_worktime = $extra_worktime;
        $data->save();
    
        return redirect()->to('attendance/view')->with('success', 'Attendance marked successfully.');
    }
    
    

    public function view()
    {
        $return = Attendance::with(['employee', 'attendancestatus'])->get();
        return view('attendance.view', compact('return'));
    }

    public function destroy($id)
    {
        {
            $employee = Attendance::findOrFail($id); 
            $employee->delete(); 
            return redirect()->to('attendance/view')->with('success', 'Attendance deleted successfully.');
        
            $data->save();

        }
    
    }
    
}

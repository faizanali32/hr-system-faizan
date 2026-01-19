<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\ApplyLeave;
use App\Models\Department;
use App\Models\Salary;
use App\Models\Bonus;
use App\Models\Deduction;
use App\Models\AllowLeave;
use App\Models\Officetiming;

use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {

      
$netSalaries = Salary::with(['employee', 'bonuses', 'deductions'])
    ->latest('date') // show recent first
    ->take(5) // limit to 5 entries; remove if you want all
    ->get()
    ->map(function ($salary) {
        $bonusTotal = $salary->bonuses->sum('bonus');
        $deductionTotal = $salary->deductions->sum('deduction');
        $net = $salary->basic_salary + $bonusTotal - $deductionTotal;

        return [
            'name' => optional($salary->employee)->firstname . ' ' . optional($salary->employee)->lastname,
            'net_salary' => $net,
            'date' => $salary->date,
        ];
    });


        $employeeCount = Employee::count();

        $today = Carbon::today();

        $presentToday = Attendance::with('status')
            ->whereDate('date', $today)
            ->whereHas('status', function ($query) {
                $query->whereIn('attendance_status', ['present(on-time)', 'present(late)', 'present(short-leave)']);
            })
            ->count();

        $appliedLeaves = ApplyLeave::where('leave_status', 'pending')->count();

        $employeesOnLeaveToday = ApplyLeave::where('leave_status', 'approve')
            ->whereDate('from_date', '<=', $today)
            ->whereDate('to_date', '>=', $today)
            ->count();

        $employeeId = auth()->user()->employee_id;
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $leaves = ApplyLeave::where('employee_id', $employeeId)
            ->where('leave_status', 'approve')
            ->whereDate('from_date', '>=', $startOfMonth)
            ->whereDate('to_date', '<=', $endOfMonth)
            ->get();

        $totalLeaveDays = 0;
        foreach ($leaves as $leave) {
            $from = Carbon::parse($leave->from_date);
            $to = Carbon::parse($leave->to_date);
            $totalLeaveDays += $from->diffInDays($to) + 1;
        }

        $paidLeaves = min(2, $totalLeaveDays);
        $unpaidLeaves = max(0, $totalLeaveDays - 2);

        $presentCount = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereHas('status', function ($query) {
                $query->whereIn('attendance_status', ['present(on-time)', 'present(late)', 'present(short-leave)']);
            })
            ->count();

        $newHires = Employee::whereBetween('joining_date', [$startOfMonth, $endOfMonth])->count();

        $departmentStats = Department::withCount('employees')->get();

    $leavesAllowed = AllowLeave::value('allow_leave'); // Fetch the 'allow_leave' column from first row

    $officeTiming = OfficeTiming::first(); // Get the first record

        return view('dashboard.dashboard', compact(
            'employeeCount',
            'presentToday',
            'appliedLeaves',
            'employeesOnLeaveToday',
            'paidLeaves',
            'unpaidLeaves',
            'presentCount',
            'newHires',
            'departmentStats',
             'netSalaries',
             'leavesAllowed',
             'officeTiming'
        ));
    }
}

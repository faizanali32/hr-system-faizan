<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id', 
        'time_in', 
        'time_out', 
        'date', 
        'attendancestatus_id', 
        'total_worktime', 
        'delay', 
        'extra_worktime'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function attendancestatus()
    {
        return $this->belongsTo(AttendanceStatus::class,);
    }

public function status()
{
    return $this->belongsTo(AttendanceStatus::class, 'attendancestatus_id');
}


}

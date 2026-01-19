<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Applyleave extends Model
{
    protected $fillable = [
        'employee_id', 
        'leavetype_id', 
        'from_date', 
        'to_date', 
        'reason', 
    ];


public function leavetype()
{
    return $this->belongsTo(Leavetype::class);
}

public function employee()
{
    return $this->belongsTo(Employee::class);
}

public function getTotalDaysAttribute()
{
 
    return Carbon::parse($this->from_date)->diffInDays(Carbon::parse($this->to_date)) + 1;
}

}

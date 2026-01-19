<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
   
    protected $fillable = [
        'employee_id','applyleave_id', 'date', 'bonus', 'unpaid_leaves', 'deduction', 'net_payable'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function applyleave()
    {
        return $this->belongsTo(Applyleave::class, 'applyleave_id');
    }

    public function bonuses()
    {
        return $this->hasMany(Bonus::class, 'salary_id');  
    }

    public function deductions()
    {
        return $this->hasMany(Deduction::class, 'salary_id');  
    }

    public function getNetPayableAttribute()
{
    $totalBonuses = $this->bonuses->sum('bonus');
    $totalDeductions = $this->deductions->sum('deduction');
    
    return $this->basic_salary + $totalBonuses - $totalDeductions;
}


}

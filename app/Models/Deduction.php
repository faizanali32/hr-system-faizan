<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deduction extends Model
{
    protected $fillable = [
        'salary_id',  
        'deduction_type_id',
        'deduction',
        'reason',
    ];

     
    public function salary()
    {
        return $this->belongsTo(Salary::class, 'salary_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function deduction_type()
    {
        return $this->belongsTo(DeductionType::class);
    }
}

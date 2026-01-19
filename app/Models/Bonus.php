<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $fillable = [
        'salary_id',  
        'bonus_type_id',
        'bonus',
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

    public function bonus_type()
    {
        return $this->belongsTo(BonusType::class);
    }
}

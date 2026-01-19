<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobapplication extends Model
{
    protected $fillable = [
        'job_id', 
        'applicant_name', 
        'email', 
        'phone', 
        'experience_level', 
        'expected_salary', 
        'cover_letter', 
        'resume', 
        'status', 
    ];

    
    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}

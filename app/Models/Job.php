<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        
        'designation_id', 
        'description', 
        'required_experience', 
        'salary', 
        'posted_date', 
        'status', 
    ];


public function designation()
{
    return $this->belongsTo(Designation::class);
}
}

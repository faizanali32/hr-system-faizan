<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class Employee extends Model
{
    use HasRoles;

    protected $fillable = [
        'firstname', 
        'lastname', 
        'email', 
        'date_of_birth', 
        'gender', 
        'profile_image',
        'employment_id', 
        'status_id', 
        'designation_id', 
        'department_id', 
        'relation_id', 
        'joining_date',
        'salary', 
        'contact_number', 
        'identity_number', 
        'permanent_address',
        'current_address', 
        'emergency_address', 
        'emergency_contact'
    ];

    public function employment()
    {
        return $this->belongsTo(Employment::class);
    }
    
    public function status()
    {
        return $this->belongsTo(Status::class,);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function relation()
    {
        return $this->belongsTo(Relation::class);
    }
   
    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }
    
 
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'model_has_roles', 'model_id', 'role_id')
                    ->where('model_type', User::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
public function salaries()
{
    return $this->hasMany(Salary::class);
}


}

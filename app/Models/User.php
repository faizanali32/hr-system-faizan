<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Employee;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

    class User extends Authenticatable 
    {
        use HasFactory, Notifiable, HasRoles;
    
        protected $fillable = [
            'name',
            'email',
            'password',
            'profile_image',
           
        ];

        

public function employee()
{
    return $this->belongsTo(Employee::class, 'employee_id');
}




    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Laravel will automatically hash the password
        ];
    }
}

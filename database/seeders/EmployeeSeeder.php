<?php

namespace Database\Seeders;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::create([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => Hash::make('password123'), // Hash the password
            'roles' => 'Admin',
            'date_of_birth'=> '2001-04-01',
            'gender'=> '1',
            'status_id'=> '1',
            'designation_id'=> '1',
            'department_id'=> '1',
            'relation_id'=> '1',
            'joining_date'=> '2024-03-01',
            'salary'=> '30000',
            'contact_number'=> '4567321456',
            'identity_number'=> '1234566785',
            'permanent_address'=> 'pfprofp',
            'current_address'=> 'pekf',
            'emergency_address'=> 'fjfi',
            'emergency_contact'=> '2345666666',
            'employment_id'=>'2',
        ]);

    }
}

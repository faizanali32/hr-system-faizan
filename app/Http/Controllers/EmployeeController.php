<?php


namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Status;
use App\Models\Employee;
use App\Models\Employment;
use App\Models\Relation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create employee')->only('create');
        $this->middleware('permission:view employee')->only('index'); // ✅ use method name
        $this->middleware('permission:edit employee')->only(['edit', 'update']);
        $this->middleware('permission:delete employee')->only('destroy');
        $this->middleware('permission:show_employee_details')->only('show'); // ✅ use method name
        
    }

    public function create()
    {
        $statuses = Status::all(); 
        $designations = Designation::all();
        $employments = Employment::all();
        $designations = Designation::all();
        $departments = Department::all();
        $relations = Relation::all();
        $roles =Role::all();
        return view('employee.create', compact('statuses','designations','employments','departments','relations','roles'));
    }
    

    public function store(Request $req)
{
    $req->validate([
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    
    $employee = new Employee();
    $employee->firstname = $req->first_name;
    $employee->lastname = $req->last_name;
    $employee->email = $req->email;
    $employee->date_of_birth = $req->dob;
    $employee->gender = $req->gender;
    $employee->employment_id = $req->employment_id;
    $employee->status_id = $req->status_id;
    $employee->designation_id = $req->designation_id;
    $employee->department_id = $req->department;
    $employee->relation_id = $req->relation;
    $employee->joining_date = $req->joining_date;
    $employee->salary = $req->salary;
    $employee->contact_number = $req->contact;
    $employee->identity_number = $req->identity_number;
    $employee->permanent_address = $req->permanent_address;
    $employee->current_address = $req->current_address;
    $employee->emergency_address = $req->emergency_address;
    $employee->emergency_contact = $req->emergency_contact;

    if ($req->hasFile('image')) {
        $image = $req->file('image');
        $imagePath = $image->store('employees', 'public');
        $employee->image = $imagePath;
    }

    $employee->save(); // ✅ Save employee first to get the ID

    // Step 2: Create and link user
    $user = new User;
    $user->name = $req->first_name . " " . $req->last_name;
    $user->email = $req->email;
    $user->password = Hash::make('12345678');
    $user->employee_id = $employee->id; // ✅ Now this has a value
    $user->save();

    return redirect()->to('employee/view')->with('success', 'Employee created successfully.');
}


    public function index()
{
    
    $return = Employee::with(['employment','status', 'designation', 'department', 'relation','roles'])->get();
    $roles=Role::all();
    return view('employee.view', compact('return','roles'));
}

public function show($id) 
{
    $return = Employee::with(['employment', 'status', 'designation', 'department', 'relation','roles','user'])->findOrFail($id);
    $roles=Role::all();
    return view('employee.detail', compact('return','roles'));
}




    public function edit($id){ 
        $return= Employee::findOrFail($id);
        $employments=Employment::all();
        $statuses = Status::all(); 
        $designations=Designation::all();
        $departments=Department::all();
        $relations=Relation::all();
        $roles=Role::all();
        return view('employee.edit', compact('return','employments','statuses','designations','departments','relations','roles'));
    }
    
    public function update(Request $req, $id)
    
    {
  


        $data = Employee::findOrFail($id);
        $data->firstname = $req->first_name;
        $data->lastname = $req->last_name;
        $data->email = $req->email;
        $data->date_of_birth = $req->dob;
        
        $data->employment_id = $req->employment_id;

        $data->status_id = $req->status_id; 
        $data->designation_id = $req->designation_id;  
        $data->department_id = $req->department_id; 
        $data->relation_id = $req->relation_id;  
        $data->joining_date = $req->joining_date;
        $data->salary = $req->salary;
        $data->identity_number = $req->identity_number;
        $data->permanent_address = $req->permanent_address;
        $data->current_address = $req->current_address;
        $data->emergency_address = $req->emergency_address;
        $data->emergency_contact = $req->emergency_contact;
 
     
        if ($req->hasFile('profile_image')) {
            // Delete the old image if it exists
            if ($data->image && \Storage::disk('public')->exists($data->image)) {
                \Storage::disk('public')->delete($data->image);
            }
        
        // Store the new image
        $image = $req->file('profile_image');
        $imagePath = $image->store('employees', 'public');
        $data->image = $imagePath;
    }

        $data->save();
    
   
        return redirect()->route('employee.view')->with('success', 'Employee updated successfully.');
    }
    

public function destroy($id)
{
    $employee = Employee::findOrFail($id); 
    $employee->delete(); 
    return redirect()->route('employee.view')->with('success', 'Employee deleted successfully.');;

    $data->save();
}

}

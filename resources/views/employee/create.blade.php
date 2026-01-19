@extends('layouts.master')

@section('css')
    <style>
        .error-message {
            position: relative;
            left: 40%;
            background-color: white;
            color: red !important;
            width: 200px;
            min-width: 100px;
            min-height: 50px;
            padding: 10px;
            border: 1px solid red;
            border-radius: 5px;
        }
    </style>
@endsection

@section('content')
    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <div class="error-message">
                    {{ $error }}
                </div>
            @endforeach
        </div>
    @endif

    <form action="{{ url('employee/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Add New Employee</h5>
                        <a href="{{ url('employee/view') }}" class="btn btn-danger" role="button">View Records</a>
                    </div>

                    <div class="card-body">
                        <!-- Personal Information -->
                        <h5 class="card-header">Personal Information</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control"
                                        placeholder="Enter First name" required pattern="^[A-Za-z\s]{2,50}$"
                                        title="Name must be 2-50 letters long and cannot include numbers or special characters.">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control"
                                        placeholder="Enter Last name" required pattern="^[A-Za-z\s]{2,50}$"
                                        title="Name must be 2-50 letters long and cannot include numbers or special characters.">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Enter Email Address" title="Email should be i.e example@gmail.com."
                                        required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control" required
                                        max="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select name="gender" class="form-control" required>
                                        <option value="">Select...</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>

                           
                        <!-- Employee Details -->
                        <h5 class="card-header">Employee Details</h5>
                        <div class="row">

                            

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="employment_id" class="form-label">Employment Type</label>
                                    <select name="employment_id" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($employments as $employment)
                                            <option value="{{ $employment->id }}">{{ $employment->employment_type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="status_id" class="form-label">Status</label>
                                    <select name="status_id" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->statusname }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="designation_id" class="form-label">Designation</label>
                                    <select name="designation_id" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}">{{ $designation->jobtitle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="department" class="form-label">Department</label>
                                    <select name="department" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->department_name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="joining_date" class="form-label">Joining Date</label>
                                    <input type="date" name="joining_date" class="form-control" required
                                        max="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="role" class="form-label">Salary</label>
                                    <input type="number" class="form-control" name="salary"
                                        placeholder="Enter Salary Here..." required title="must be in digits i.e 123.">
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <h5 class="card-header">Contact Information</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="contact" class="form-label">Contact#</label>
                                    <input type="tel" name="contact" class="form-control"
                                        placeholder="Enter Contact Number" required pattern="^\d{10,15}$"
                                        title="Contact number must be 10-15 digits.">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="identity_number" class="form-label">Identity/CNIC#</label>
                                    <input type="text" name="identity_number" class="form-control"
                                        placeholder="Enter CNIC Number.." required
                                        pattern="^\d{5}-\d{7}-\d{1}$" maxlength="15"
                                        title="CNIC must be in the format 12345-1234567-1 (13 digits with dashes).">
                                </div>
                            </div>


                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="address" class="form-label">Permanent Address</label>
                                    <textarea name="permanent_address" class="form-control" rows="3" placeholder="Enter Permanent Address" required></textarea>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="emergency_address" class="form-label"> Current Address</label>
                                    <textarea name="current_address" class="form-control" rows="3" placeholder="Enter Current Address" required></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <h5 class="card-header">Emergency Contact</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="emergency_contact" class="form-label">Emergency Contact Number</label>
                                    <input type="tel" name="emergency_contact" class="form-control"
                                        placeholder="Enter Emergency Contact Number" required pattern="^\d{10,15}$"
                                        title="Contact number must be 10-15 digits.">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="role" class="form-label">Relation</label>
                                    <select name="relation" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($relations as $relation)
                                            <option value="{{ $relation->id }}">{{ $relation->relation }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="emergency_address" class="form-label">Emergency Contact Address</label>
                                    <textarea name="emergency_address" class="form-control" rows="3" placeholder="Enter Emergency Contact Address"
                                        required></textarea>
                                </div>
                            </div>


                        </div>

                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Add Employee</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('js')
@endsection

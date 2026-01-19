@extends('layouts.master')
@section('css')
@endsection

@section('content')
    <form action= "{{ url('employee/edit/' . $return->id) }}"method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Edit Employee</h5>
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
                                        value="{{ $return->firstname }}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control"
                                        value="{{ $return->lastname }}" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="{{ $return->email }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control"
                                        value="{{ $return->date_of_birth }}" required max="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select name="gender" class="form-control" value="{{ $return->gender }}" required>

                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <!-- Employee Details -->
                        <h5 class="card-header">Employee Details</h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="employment_type" class="form-label">Employment Type</label>
                                    <select name="employment_id" class="form-control" required>

                                        @foreach ($employments as $employment)
                                            <option value="{{ $employment->id }}"
                                                {{ $return->employment_id == $employment->id ? 'selected' : '' }}>
                                                {{ $employment->employment_type }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="status_id" class="form-label">Status</label>
                                    <select name="status_id" class="form-control" required>

                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->id }}"
                                                {{ $return->status_id == $status->id ? 'selected' : '' }}>
                                                {{ $status->statusname }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="designation_id" class="form-label">Designation</label>


                                    <select name="designation_id" class="form-control" required>
                                        <option value="" disabled>Select Designation</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}"
                                                {{ $designation->id == old('designation_id', $return->designation_id) ? 'selected' : '' }}>
                                                {{ $designation->jobtitle }}
                                            </option>
                                        @endforeach
                                    </select>



                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="department" class="form-label">Department</label>
                                    <select name="department_id" class="form-control" required>

                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}"
                                                {{ $return->department_id == $department->id ? 'selected' : '' }}>
                                                {{ $department->department_name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="joining_date" class="form-label">Joining Date</label>
                                    <input type="date" name="joining_date" class="form-control"
                                        value="{{ $return->joining_date }}" required max="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="role" class="form-label">Salary</label>
                                    <input type="number" class="form-control" name="salary"
                                        placeholder="Enter Salary Here..." value="{{ $return->salary }}" required>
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
                                        value="{{ $return->contact_number }}" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="identity_number" class="form-label">Identity/CNIC#</label>
                                    <input type="text" name="identity_number" class="form-control"
                                        value="{{ $return->identity_number }}" required>
                                </div>
                            </div>


                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="address" class="form-label">Permanent Address</label>
                                    <textarea name="permanent_address" class="form-control" rows="3" required>{{ $return->permanent_address }}</textarea>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="emergency_address" class="form-label"> Current Address</label>
                                    <textarea name="current_address" class="form-control" rows="3" placeholder="Enter Current Address" required>{{ $return->current_address }}</textarea>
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
                                        value="{{ $return->emergency_contact }}" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="role" class="form-label">Relation</label>
                                    <select name="relation_id" class="form-control" required>

                                        @foreach ($relations as $relation)
                                            <option value="{{ $relation->id }}"
                                                {{ $return->relation_id == $relation->id ? 'selected' : '' }}>
                                                {{ $relation->relation }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="emergency_address" class="form-label">Emergency Contact Address</label>
                                    <textarea name="emergency_address" class="form-control" rows="3" required>{{ $return->emergency_address }}</textarea>
                                </div>
                            </div>


                        </div>

                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Update</button>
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

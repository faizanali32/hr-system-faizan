@extends('layouts.master')

@section('css')
@endsection

@section('content')
    <form action="{{ url('jobs/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Add Job</h5>
                        <a href="{{ url('jobs/view') }}" class="btn btn-danger" role="button">View Records</a>
                    </div>

                    <div class="card-body">
                        <!-- Personal Information -->

                        <div class="row">
                            <!-- Job Title / Designation Dropdown -->
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="designation_id" class="form-label">Designation/Position</label>
                                    <select name="designation_id" class="form-control" required>
                                        <option value="">Select Designation...</option>
                                        @foreach ($designations as $designation)
                                        <option value="{{ $designation->id }}">{{ $designation->jobtitle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        
                            <!-- Job Description -->
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="description" class="form-label">Job Description</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Enter job description" required></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Required Experience -->
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="required_experience" class="form-label">Required Experience (Years)</label>
                                    <input type="number" id="required_experience" name="required_experience" class="form-control" required>
                                </div>
                            </div>
                        
                            <!-- Salary -->
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="salary" class="form-label">Salary</label>
                                    <input type="number" id="salary" name="salary" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Posted Date -->
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="posted_date" class="form-label">Posted Date</label>
                                    <input type="date" id="posted_date" name="posted_date" class="form-control" required>
                                </div>
                            </div>
                        
                            <!-- Status (Open/Closed) -->
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="open">Open</option>
                                        <option value="closed">Closed</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Add Job</button>
                            </div>
                        </div>
                        
                </div>
            </div>
        </div>
    </form>
@endsection


@section('js')
    <!-- Include Flatpickr CDN -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr("#leave_dates", {
                mode: "multiple",
                dateFormat: "Y-m-d",
                minDate: "today", // Disable past dates
            });
        });
    </script>
@endsection

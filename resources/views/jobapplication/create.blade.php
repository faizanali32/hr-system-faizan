@extends('layouts.master')

@section('css')
@endsection

@section('content')
    <form action="{{ url('jobapplication/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Add Job Application</h5>
                        <a href="{{ url('jobapplication/view') }}" class="btn btn-danger" role="button">View Records</a>
                    </div>

                    <div class="card-body">
                        
                        <div class="row">
                            
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="job_id" class="form-label">Job</label>
                                    <select name="job_id" class="form-control" required>
                                        <option value="">Select Job...</option>
                                        @foreach ($jobs as $job)
                                            <option value="{{ $job->id }}">{{ $job->designation->jobtitle }} - {{ $job->description }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="applicant_name" class="form-label">Applicant Name</label>
                                    <input type="text" id="applicant_name" name="applicant_name" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                         
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" required>
                                </div>
                            </div>

                          
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="phone" class="form-label">Contact</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                      
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="experience_level" class="form-label">Experience (Years)</label>
                                    <input type="number" id="experience_level" name="experience_level" class="form-control" required>
                                </div>
                            </div>

                       
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="expected_salary" class="form-label">Expected Salary</label>
                                    <input type="number" id="expected_salary" name="expected_salary" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="cover_letter" class="form-label">Cover Letter</label>
                                    <textarea name="cover_letter" class="form-control" rows="4" placeholder="Briefly describe why you are applying" required></textarea>
                                </div>
                            </div>

                            
                               
                                <div class="col-6">
                                    <div class="mb-4">
                                        <label for="resume" class="form-label">Resume</label>
                                        <input type="file" id="resume" name="resume" class="form-control" required>
                                    </div>
                                </div>

                        </div>

                  

    

                            

                        

                     
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Submit Application</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>
@endsection

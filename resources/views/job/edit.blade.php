@extends('layouts.master')
@section('css')
@endsection

@section('content')
<form action= "{{ url('jobs/update/'.$return->id) }}"method="POST" >
    @csrf

    <div class="row g-6">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Edit Job</h5>
                    <a href="{{ url('jobs/view') }}" class="btn btn-danger" role="button">View Records</a>
                </div>

                <div class="card-body">
                  
                    <!-- Employee Details -->
                    <h5 class="card-header"></h5>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="designation_id" class="form-label">Designation/Position</label>
                                    <select name="designation_id" class="form-control" required>
                                 
                                    @foreach ($designations as $designation)
                                    <option value="{{ $designation->id }}" {{ $return->designation_id == $designation->id ? 'selected' : '' }}>{{ $designation->jobtitle }}
                                    </option>
                                @endforeach
                                   
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-4">
                                <label for="description" class="form-label">Job Description</label>
                                <textarea name="description" class="form-control" rows="3"  required>{{$return->description}}</textarea>
                            </div>
                        </div>
                    </div>

                   
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="required_experience" class="form-label">Required Experience (Years)</label>
                                <input type="number" id="required_experience" name="required_experience" class="form-control"  value="{{$return->required_experience}}" required>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-4">
                                <label for="salary" class="form-label">Salary</label>
                                <input type="number" id="salary" name="salary" class="form-control"  value="{{$return->salary}}"  required>
                            </div>
                        </div>
                    </div>

               
                    
            
            <div class="row">
                <!-- Posted Date -->
                <div class="col-6">
                    <div class="mb-4">
                        <label for="posted_date" class="form-label">Posted Date</label>
                        <input type="date" id="posted_date" name="posted_date" class="form-control" value="{{$return->posted_date}}" required>
                    </div>
                </div>
            
                <!-- Status (Open/Closed) -->
                <div class="col-6">
                    <div class="mb-4">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="open" {{ (isset($return) && $return->status == 'open') ? 'selected' : '' }}>Open</option>
                            <option value="closed" {{ (isset($return) && $return->status == 'closed') ? 'selected' : '' }}>Closed</option>
                            <option value="pending" {{ (isset($return) && $return->status == 'pending') ? 'selected' : '' }}>Pending</option>
                        </select>
                        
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

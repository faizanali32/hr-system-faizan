@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Add new Attendance-Status</h5>
      
          

            <a href="{{ url('attendancestatus/view') }}" class="btn btn-danger" role="button">
               View Status
            </a>
            
            
    </div>
    
    <div class="card-body">
        <form action="{{url('attendancestatus/store') }}" method="POST">
            @csrf
            <div class="mb-3">
               
                    <label for="name" class="form-label">Status Name</label>
                    <input type="text" name="attendance_status" class="form-control"  required >
             
                
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Number of Leaves_Allowed</h5>
      
          

            <!-- Add New Record Button -->
            <a href="{{ url('allowleave/view') }}" class="btn btn-danger" role="button">
               View Allowed Leaves
            </a>
            
            
    </div>
    
    <div class="card-body">
        <form action="{{url('allowleave/store') }}" method="POST">
            @csrf
            <div class="mb-3">
               
                    <label for="name" class="form-label">leaves_allowed</label>
                    <input type="text" name="allow_leave" class="form-control"  required >
             
                
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection

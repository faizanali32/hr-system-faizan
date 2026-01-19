@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Add Permissions</h5>
      
          

            <!-- Add New Record Button -->
            <a href="{{ url('permissions/view') }}" class="btn btn-danger" role="button">
               View 
            </a>
            
            
    </div>
    
    <div class="card-body">
        <form action="{{ url('permissions/store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="permission" class="form-label">Allow permission</label>
                <input type="text" name="name" class="form-control"  required>
                
                <!-- Validation Error Message -->
                @error('name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>




  


@endsection

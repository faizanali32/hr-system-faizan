@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Add new Bonus-Type</h5>
      
          

            <a href="{{ url('deduction_type/view') }}" class="btn btn-danger" role="button">
               View Deduction-Type
            </a>
            
            
    </div>
    
    <div class="card-body">
        <form action="{{url('deduction_type/store') }}" method="POST">
            @csrf
            <div class="mb-3">
               
                    <label for="name" class="form-label">Deduction_type </label>
                    <input type="text" name="deduction_type" class="form-control"  required >
             
                
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection

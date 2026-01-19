@extends('layouts.master')

@section('content')
<div class="card">
    <h5 class="card-header">Edit Permission</h5>
    <div class="card-body">
        <form action="{{ url('permissions/update/'.$return->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="permission" class="form-label">Allow Permission</label>
                <input type="text" name="name" class="form-control" id="statusname" value="{{ $return->name }}" required>
            
                
             @error('name')
             <div class="text-danger mt-1">{{ $message }}</div>
         @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection


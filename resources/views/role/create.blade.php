@extends('layouts.master')

@section('content')

    
    <div class="card-body">
        <form action="{{ url('role/store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Add Role</label>
                <input type="text" name="name" class="form-control" required>

                 <!-- Validation Error Message -->
                 @error('name')
                 <div class="text-danger mt-1">{{ $message }}</div>
             @enderror

            </div>
        
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Allow Permissions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($permissions as $permission)
                            <div class="col-md-3 mt-3">
                                <input type="checkbox" class="form-check-input" id="permission-{{ $permission->id }}" name="permissions[]" value="{{ $permission->id }}">
                                <label for="permission-{{ $permission->id }}">{{ $permission->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
            </div>
</div>

        

@endsection

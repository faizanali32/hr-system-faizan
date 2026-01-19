@extends('layouts.master')
@section('css')
@endsection

@section('content')
@include('component.alert')

<form action="{{ url('users/update/' . $user->id) }}" method="POST">
    @csrf

    <div class="row g-6">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Edit Users</h5>
                    <a href="{{ url('users/view') }}" class="btn btn-danger" role="button">View Records</a>
                </div>

                <div class="card-body">
                    <!-- Personal Information -->
                    <div class="row">
                        <input type="hidden" name="user_id" value="{{ $user->id }}">

                        <div class="col-6">
                            <div class="mb-4">
                                <label for="name" class="form-label">User Name</label>
                                <input type="text" name="name" class="form-control" id="username" value="{{ $user->name }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="email" class="form-label">User Email</label>
                                <input type="email" name="email" class="form-control" id="email" value="{{ $user->email }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Role Assignment -->
                  
                            @foreach ($roles as $role)
                            <div class="col-6">
                                <div class="mb-4">
                                    <input type="checkbox" class="form-check-input" id="role-{{ $role->id }}"
                                           name="roles[]" value="{{ $role->id }}"
                                           {{ $user->roles->contains($role->id) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role-{{ $role->id }}">{{ $role->name }}</label>
                                </div>
                            </div>
                        @endforeach
                        
                

                    <!-- Submit Button -->
                    <div class="row">
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</form>
@endsection

@section('js')
@endsection

@extends('layouts.master')
@section('css')
@endsection

@section('content')
   {{-- Include Alert Component --}}
   @include('component.alert')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Users</h5>
        </div>
        
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($users as $user)
                    <tr>
                        <td><span class="">{{ $user->name }}</span></td>
                        <td><span class="">{{ $user->email }}</span></td>
                        <td>
                            <span class="badge bg-label-secondary">
                                @if ($user->roles->isNotEmpty()) 
                                    {{ $user->roles->pluck('name')->implode(', ') }}
                                @else
                                    No Role Assigned
                                @endif
                            </span> 
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ url('users/edit/'. $user->id) }}">
                                        <i class="bx bx-edit me-1"></i> Edit
                                    </a>                                        
                                    <a class="dropdown-item" href="{{ url('users/delete/'. $user->id) }}" 
                                        onclick="return confirm('Are you sure you want to delete this user?');">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('js')
@endsection

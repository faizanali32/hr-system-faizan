@extends('layouts.master')
@section('css')
@endsection

@section('content')
    @include('component.alert')


    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Employees</h5>



            <!-- Add New Record Button -->
            {{-- @if(auth()->user()->hasPermission('add employee'))
            <a href="{{ url('employee/create') }}" class="btn btn-danger" role="button">
                <i class="icon-base bx bx-plus"></i>Add Employee
            </a>
            @endif --}}

           





        </div>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <!--
                            <th>Date_of_Birth</th>
                            <th>Gender</th>
                            -->
                        <th>Employment_type</th>
                        <th>Status</th>
                        <!--
                            
                            -->

                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                            <td><i class=" bx-md  "></i> <span>{{ $view->firstname }} {{ $view->lastname }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->email }}</span></td>
                            <td>
                                <span class="badge bg-label-secondary">
                                    @if ($view->user && $view->user->roles->count() > 0)
                                        {{ implode(', ', $view->user->roles->pluck('name')->toArray()) }}
                                    @else
                                        No Role Assigned
                                    @endif
                                </span> 
                            </td>
                            
                            
                            <td><i class=" bx-md "></i><span>{{ $view->employment->employment_type }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->status->statusname }}</span></td>
        
                            <td class="d-flex align-items-center dtr-hidden" style="display: none;">
                                <div class="d-inline-block"><a href="javascript:;"
                                        class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i
                                            class="icon-base bx bx-dots-vertical-rounded"></i></a>
                                            <ul class="dropdown-menu dropdown-menu-end m-0">
                                                <li>
                                                    <a href="{{ url('employee/detail/' . $view->id) }}" class="dropdown-item">Details</a>
                                                </li>
                                            
                                                <div class="dropdown-divider"></div>
                                            
                                                <li>
                                                    <a href="javascript:void(0);" class="dropdown-item text-danger delete-record"
                                                       data-id="{{ $view->id }}">Delete</a>
                                                </li>
                                            </ul>
                                </div><a href="{{ url('employee/edit/' . $view->id) }}" class="btn btn-icon item-edit"><i
                                        class="icon-base bx bx-edit icon-sm"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
       
        document.querySelectorAll('.delete-record').forEach(function (button) {
            button.addEventListener('click', function () {
                let employeeId = this.getAttribute('data-id'); 

                Swal.fire({
                    title: "Are you sure,you want to delete?",
                    text: "Data will be removed permanently!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes!",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                       
                        window.location.href = "{{ url('employee/delete/') }}/" + employeeId;
                    }
                });
            });
        });
    });
</script>
@endsection

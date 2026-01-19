@extends('layouts.master')
@section('css')
@endsection

@section('content')
@include('component.alert')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Employee Attendances</h5>
        <a href="{{ url('attendance/create') }}" class="btn btn-danger" role="button">
            <i class="icon-base bx bx-plus"></i> Add Attendance
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Total time</th>
                    <th>Delay</th>
                    <th>Extra Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($return as $view)
<tr>
    <td><i class=" bx-md "></i><span>{{ $view->employee->firstname }} {{ $view->employee->lastname }} </span></td>
    <td>{{ ($view->date) }}</td>
    <td>{{ ($view->total_worktime) }}</td>
    <td>{{ ($view->delay) }}</td>
    <td>{{ ($view->extra_worktime) }}</td>
    <td>{{ $view->attendancestatus->attendance_status }}</td>

    <td>
        <div class="dropdown">
            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                <i class="bx bx-dots-vertical-rounded"></i>
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{url('attendance/delete/'.$view->id)}}">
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

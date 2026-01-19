@extends('layouts.master')
@section('css')
@endsection

@section('content')
@include('component.alert')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Office Timing</h5>
      
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Entry Time</th>
                    <th>Exit Time</th>
                    <th>Break Hours</th>
                    <th>Working Hours</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($return as $view)
                <tr>
                    <td>{{ ($view->entry_time) }}</td>
                    <td>{{ ($view->exit_time)}}</td>
                    <td>{{ $view->break_hours }}</td> 
                    <td>{{ $view->working_hours }}</td> 
                    
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{url('officetime/edit/'.$view->id)}}">
                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <a class="dropdown-item" href="{{url('officetime/delete/'.$view->id)}}">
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

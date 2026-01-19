@extends('layouts.master')
@section('css')
@endsection

@section('content')
@include('component.alert')
    

    <div class="card">
      
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Approve Leaves</h5>
              
                  
    
                    <!-- Add New Record Button -->
                    <a href="{{ url('applyleave/create') }}" class="btn btn-danger" role="button">
                       <i class="icon-base bx bx-plus"></i>Create Leave
                    </a>
                    
                     
                
                 
               
            </div>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Leave_type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Applied On</th>
                        <th>Paid</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                            
                            <td><i class=" bx-md "></i><span>{{ $view->employee->firstname }} {{ $view->employee->lastname }} </span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->leavetype->leave_type }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->from_date }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->to_date }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->total_days }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->reason }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->created_at }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->paid }}</span></td>
                            
                            <td>
                                <form action="{{ url('applyleave/approve') }}" method="POST" class="d-inline">
                                    @csrf

                                <button type="submit" class="btn  btn-success me-3">Approve</button>
                                <input type="hidden" name="id"  value={{ $view->id }}>
                                </form>

                                <form action="{{ url('applyleave/deny') }}" method="POST" class="d-inline">
                                    @csrf

                                <button type="submit" class="btn rounded-pill btn-danger">Deny</button>
                                <input type="hidden" name="id" id="" value={{ $view->id }}>

                                </form>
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

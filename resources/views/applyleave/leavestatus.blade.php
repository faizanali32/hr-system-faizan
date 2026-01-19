@extends('layouts.master')
@section('css')
@endsection

@section('content')
@include('component.alert')
    

    <div class="card">
      
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Leave Status</h5>
              
                  
    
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
                        <th>Starting_date</th>
                        <th>Ending_date</th>
                        <th>No of Days</th>
                        <th>Paid</th>
                        <th >Status</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                            <td><i class=" bx-md "></i><span>{{ $view->employee->firstname }} {{ $view->employee->lastname }}  </span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->leavetype->leave_type }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->from_date }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->to_date }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->total_days }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->paid }}</span></td>
                            <td>
                                @if( $view->leave_status=='approved')
                                <span class="btn rounded-pill btn-success">{{ $view->leave_status }}</span>
                                @elseif ($view->leave_status=='denied')
                                <span class="btn rounded-pill btn-danger">{{ $view->leave_status }}</span>
                                  @else
                                  <span class="btn rounded-pill btn-warning">{{ $view->leave_status }}</span>

                                @endif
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

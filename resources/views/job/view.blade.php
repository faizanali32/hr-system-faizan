@extends('layouts.master')
@section('css')
@endsection

@section('content')
@include('component.alert')
    

    <div class="card">
      
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Jobs</h5>
              
                  
    
                    <!-- Add New Record Button -->
                    <a href="{{ url('jobs/create') }}" class="btn btn-danger" role="button">
                       <i class="icon-base bx bx-plus"></i>Create Job
                    </a>
                    
                     
                
                 
               
            </div>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Position</th>
                        <th>Job_Description</th>
                        <th>Required_Experience(YEARS)</th>
                        <th>Salary</th>
                        <th>Post_Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                            
                            <td><i class=" bx-md "></i><span>{{ $view->designation->jobtitle }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->description }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->required_experience }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->salary }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->posted_date }}</span></td>
                            <td><i class=" bx-md "></i><span>{{ $view->status }}</span></td>
                            
                            
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{url('jobs/edit/'.$view->id)}}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        <a class="dropdown-item" href="{{url('jobs/delete/'.$view->id)}}"><i class="bx bx-trash me-1"></i>
                                            Delete</a>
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

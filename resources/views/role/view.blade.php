@extends('layouts.master')
@section('css')
@endsection

@section('content')
   {{-- Include Alert Component --}}
   @include('component.alert')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Roles</h5>
          
              

                <!-- Add New Record Button -->
                <a href="{{ url('role/create') }}" class="btn btn-danger" role="button">
                    <i class="icon-base bx bx-plus"></i>Add Role
                 </a>
                
                 
            
             
           
        </div>
        
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Role</th>
                        <th>Permissions</th>
                        <th>Actions</th>
                    
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                          
                            

                            <td><span class="badge bg-black me-1">{{ $view->name }}</span></td>

                            <td>
                                @foreach ($view->permissions as $permission) 
                                    <span class="  badge bg-label-secondary me-1">{{ $permission->name }}</span>
                                @endforeach
                            </td>
                            
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">


                                        <a class="dropdown-item" href="{{url('role/edit/'.$view->id)}}"><i class="bx bx-trash me-1"></i>
                                            Edit</a>                                        

                                        <a class="dropdown-item" href="{{url('role/delete/'.$view->id)}}"><i class="bx bx-trash me-1"></i>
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

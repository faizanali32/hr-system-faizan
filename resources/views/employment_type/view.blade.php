@extends('layouts.master')
@section('css')
@endsection

@section('content')


    {{-- Include Alert Component --}}
    @include('component.alert')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Employment_type</h5>
          
              

                <!-- Add New Record Button -->
                <a href="{{ url('employment_type/create') }}" class="btn btn-danger" role="button">
                   <i class="icon-base bx bx-plus"></i>Add Employment_type
                </a>
                
                 
            
             
           
        </div>
       
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Employment_type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                            <td><i class=" bx-md  "></i> <span>{{ $view->employment_type }}</span></td>
                           

                            
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{url('employment_type/edit/'.$view->id)}}"><i
                                                class="bx bx-edit-alt me-1" ></i> Edit</a>
                                        <a class="dropdown-item" href="{{url('employment_type/delete/'.$view->id)}}"><i class="bx bx-trash me-1"></i>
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

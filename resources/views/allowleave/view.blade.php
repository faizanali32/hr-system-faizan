@extends('layouts.master')
@section('css')
@endsection

@section('content')
   {{-- Include Alert Component --}}
   @include('component.alert')

    <div class="card">
        
        
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Number of allowed_leaves</th>
                        <th>Actions</th>
                    
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($return as $view)
                        <tr>
                          
                            

                            <td><span class="badge bg-label-primary me-1">{{ $view->allow_leave }}</span></td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{url('allowleave/edit/'.$view->id)}}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        <a class="dropdown-item" href="{{url('allowleave/delete/'.$view->id)}}"><i class="bx bx-trash me-1"></i>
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

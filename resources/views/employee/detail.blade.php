@extends('layouts.master')

@section('css')
@endsection

@section('content')
    @include('component.alert')

    <div class="container mt-5">
        <h4 class="mb-3">Employee Detail</h4>

       
        <div class="alert alert-dark mt-2" role="alert">
        
          
               
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/profile') }}">My Profile</a>
                        </li>

                    <li class="breadcrumb-item">
                        <a href="{{ url('/employee/create') }}">Add Employee</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ url('/employee/view') }}">Employees</a>
                    </li>
                
                  </ol>
                </nav>
              
          

        </div>

        <div class="row">
           
            <div class="col-md-3">
                <div class="card text-center p-3">
                   
                             
                        
                            
    @if ($return->user && $return->user->profile_image)
    <img src="{{ asset('storage/' . $return->user->profile_image) }}"
         class="rounded-circle mx-auto d-block img-fluid border border-2"
         style="width: 100px; height: 100px; object-fit: cover;">
@else
    <div class="rounded-circle bg-black border mx-auto d-block"
         style="width: 100px; height: 100px;"></div>
@endif

                                                        <h5 class="mt-3"><i class="bx-md"></i> <span>{{ $return->firstname }} {{ $return->lastname }}</span></h5>
                    <p class="text-muted"><i class="bx-md"></i> <span>{{ $return->designation->jobtitle }}</span></p>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="col-md-9">
                <div class="card p-3">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#overview">Overview</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#emergency">Emergency Contact</a>
                        </li>
                       
                    </ul>

                    <div class="tab-content mt-3">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th>Full Name</th>
                                        <td>{{ $return->firstname }} {{ $return->lastname }}</td>
                                    </tr>
                                   
                                    <tr>
                                        <th>Job</th>
                                        <td>{{ $return->designation->jobtitle }}</td>
                                    </tr>
                                    <tr>
                                        <th>DOB</th>
                                        <td>{{ $return->date_of_birth }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $return->contact_number }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $return->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $return->current_address }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Emergency Contact Tab -->
                        <div class="tab-pane fade" id="emergency">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th>Relation</th>
                                        <td>{{ $return->relation->relation }}</td>
                                    </tr>
                                    <tr>
                                        <th>Contact #</th>
                                        <td>{{ $return->emergency_contact }}</td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $return->emergency_address }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>


                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 
@endsection

@section('js')
@endsection

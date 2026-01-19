@extends('layouts.master')
@section('css')
@section('content')
  @include('component.alert')



    <form action="{{ url('department/store') }}" method="POST">
        @csrf
        
        <!-- Form controls -->
        <div class="col-12">

            
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Department Management</h5>
                      
                          
            
                            <!-- Add New Record Button -->
                            <a href="{{ url('department/view') }}" class="btn btn-danger" role="button">
                               View Record
                            </a>
                            
                             
                        
                         
                       
                    </div>
             

                <div class="card-body">


                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="exampleFormControlInput1" class="form-label">Department</label>
                                <input type="text" name="department_name" class="form-control" id="exampleFormControlInput1"
                                    placeholder="Enter your Department_Name.. " 
                                    required>
                                  
                                    


                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Add Department</button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

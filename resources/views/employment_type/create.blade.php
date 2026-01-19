@extends('layouts.master')
@section('css')
@section('content')
  @include('component.alert')



    <form action="{{ url('employment_type/store') }}" method="POST">
        @csrf
        
        <!-- Form controls -->
        <div class="col-12">

            
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Employment_Type Management</h5>
                      
                          
            
                            <!-- Add New Record Button -->
                            <a href="{{ url('employment_type/view') }}" class="btn btn-danger" role="button">
                               View Employment_type
                            </a>
                            
                             
                        
                         
                       
                    </div>
             

                <div class="card-body">


                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="exampleFormControlInput1" class="form-label">Employment_type</label>
                                <input type="text" name="employment_type" class="form-control" id="exampleFormControlInput1"
                                    placeholder="Enter your Employment_type " 
                                    required>
                                  
                                    


                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Add Employment_type</button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

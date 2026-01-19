@extends('layouts.master')
@section('css')
    <style>
        .error-message {
            position: relative;
            left: 40%;
            background-color: white;
            color: red !important;
            width: 200px;
            min-width: 100px;
            min-height: 50px;

        }
    </style>
@endsection

@section('content')
    @if ($errors)
        <div>
            @foreach ($errors->all() as $error)
                <div class="error-message">
                    {{ $error }}
                </div>
            @endforeach
        </div>
    @endif



    <form action="{{ url('designation/store') }}" method="POST">
        @csrf
        
        <!-- Form controls -->
        <div class="col-12">

            
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Designation Management</h5>
                      
                          
            
                            <!-- Add New Record Button -->
                            <a href="{{ url('designation/view') }}" class="btn btn-danger" role="button">
                               View Records
                            </a>
                            
                             
                        
                         
                       
                    </div>
             

                <div class="card-body">


                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="exampleFormControlInput1" class="form-label">Job Designation/Title</label>
                                <input type="text" name="jobtitile" class="form-control" id="exampleFormControlInput1"
                                    placeholder="Enter your job title" pattern="^[A-Z][a-z]+(\s[A-Z][a-z]+)*$"
                                    minlength="2"
                                    title="Each word must start with a capital letter  and have only letters more than 2. Example: Software Developer"
                                    required>


                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Create Designation</button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

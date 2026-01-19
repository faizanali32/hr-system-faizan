@extends('layouts.master')
@section('css')

@endsection

@section('content')

    <form action="{{ url('department/update/'.$return->id) }}" method="POST">
        @csrf
        <div class="row g-6">
            <!-- Form controls -->
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">Edit Department</h5>
                    <div class="card-body">

                
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="exampleFormControlInput1" class="form-label"  >Department</label>
                                    <input type="text" name="department_name" class="form-control" 
                                    value="{{$return->department_name}}" required>
                                </div>
                            </div>
                            
                        </div>
                        <button type="submit" class="btn btn-warning" >Update Record</button>

            </div>
        </div>

        <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

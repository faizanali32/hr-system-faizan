@extends('layouts.master')
@section('css')

@endsection

@section('content')

    <form action="{{ url('leavetype/update/'.$return->id) }}" method="POST">
        @csrf
        <div class="row g-6">
            <!-- Form controls -->
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">Edit Leave_type</h5>
                    <div class="card-body">

                
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="exampleFormControlInput1" class="form-label"  >Leave_Type</label>
                                    <input type="text" name="leave_type" class="form-control" 
                                    value="{{$return->leave_type}}" required>
                                </div>
                            </div>
                            
                        </div>
                        <button type="submit" class="btn btn-warning" >Update Leave_type</button>

            </div>
        </div>

        <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

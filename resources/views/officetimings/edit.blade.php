@extends('layouts.master')
@section('css')

@endsection

@section('content')

    <form action="{{ url('officetime/update/'.$return->id) }}" method="POST">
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
                                    <label for="leave_from" class="form-label">Entry Time</label>
                                    <input type="time" id="entry_time" name="entry_time" class="form-control"  
                                    value="{{$return->entry_time}}" required     >
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">Exit Time</label>
                                    <input type="time" id="exit_time" name="exit_time" class="form-control"  
                                    value="{{$return->exit_time}}" required    >
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="break_hours" class="form-label">Break Hours</label>
                                    <input type="time" id="" name="break_hours" class="form-control"   value="{{$return->break_hours}}" required >
                                    

                                    
                                        
                                </div>
                            </div>
                            
                            

                        </div>
                        <button type="submit" class="btn btn-warning" >Update Office-Time</button>

            </div>
        </div>

        <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

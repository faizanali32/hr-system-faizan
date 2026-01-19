@extends('layouts.master')

@section('css')
@endsection

@section('content')
    <form action="{{ url('officetime/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Office Timings</h5>
                        <a href="{{ url('officetime/view') }}" class="btn btn-danger" role="button">View Records</a>
                    </div>

                    <div class="card-body">
                       

                        <div class="row">

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">Entry Time</label>
                                    <input type="time" id="entry_time" name="entry_time" class="form-control" required 
                                           >
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">Exit Time</label>
                                    <input type="time" id="exit_time" name="exit_time" class="form-control" required 
                                           >
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="break_hours" class="form-label">Break Hours</label>
                                    <input type="time" id="" name="break_hours" class="form-control" required>
                                    

                                    
                                        
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="working_hours" class="form-label">Working Hours</label>
                                    <input type="time" id="working_hours" name="working_hours" class="form-control" required >
                                </div>
                               
                            </div>

                        </div>

                       
                     
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Add Schedule</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection


@section('js')
   
@endsection

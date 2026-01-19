@extends('layouts.master')

@section('css')

@endsection

@section('content')




    <form action="{{ url('attendance/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Add Attendance</h5>
                        <a href="{{ url('attendance/view') }}" class="btn btn-danger" role="button">View Records</a>
                    </div>

                    <div class="card-body">
                       

                        <div class="row">


                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="" class="form-label">Employee Name</label>
                                    <select name="employee_id" class="form-control" required>
                                        <option value="">Select...</option>
                                    
                                        @if(Auth::user()->hasRole('admin'))
                                            {{-- Admin can select from all employees --}}
                                            @foreach($employees as $employee)
                                                <option value="{{ $employee->id }}">
                                                    {{ $employee->firstname }} {{ $employee->lastname }}
                                                </option>
                                            @endforeach
                                        @else
                                            {{-- Regular employee can only select themselves --}}
                                            <option value="{{ Auth::user()->employee->id }}" selected>
                                                {{ Auth::user()->employee->firstname }} {{ Auth::user()->employee->lastname }}
                                            </option>
                                        @endif
                                    </select>
                                    
                                </div>
                            </div>

                           

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">Time-in</label>
                                    <input type="time" id="entry_time" name="time_in" class="form-control" required 
                                           >
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">Time-out</label>
                                    <input type="time" id="exit_time" name="time_out" class="form-control" required 
                                           >
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" readonly>
                                </div>                             
                            </div>
                            
                            

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="" class="form-label">Attendance Status</label>
                                    <select name="attendancestatus_id" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($attendancestatuses as $attendancestatus)
                                        <option value="{{ $attendancestatus->id }}">{{ $attendancestatus->attendance_status }} 
                                        </option>
                                    @endforeach
                                    </select>
                                    
                                </div>
                            </div>


                        </div>

                       
                     
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Add </button>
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

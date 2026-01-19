@extends('layouts.master')

@section('css')
@endsection

@section('content')

@include('component.alert')

    <form action="{{ url('applyleave/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Apply Leave</h5>
                        <a href="{{ url('applyleave/view') }}" class="btn btn-danger" role="button">View Records</a>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="employee_id" class="form-label">Employee Name</label>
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
                                    <label for="leavetype_id" class="form-label">Leave Type</label>
                                    <select name="leavetype_id" class="form-control" required>
                                        <option value="">Select...</option>
                                        @foreach ($leavetypes as $leavetype)
                                        <option value="{{ $leavetype->id }}">{{ $leavetype->leave_type }}
                                        </option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">From</label>
                                    <input type="date" id="leave_from" name="from_date" class="form-control" required 
                                           min="<?= date('Y-m-d'); ?>">
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_to" class="form-label">To</label>
                                    <input type="date" id="leave_to" name="to_date" class="form-control" required  min="<?= date('Y-m-d'); ?>">
                                </div>
                                @error('to_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            </div>

                        </div>

                        <div class="row ">
                            <div class="col-6">
                                <div class="mb-4 text-">
                                    <label for="reason" class="form-label">Reason</label>
                                    <textarea name="reason" class="form-control text-center" rows="3" placeholder="Enter reason for Leave" required></textarea>
                                </div>
                            </div>

                        </div>
                     
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">Add Leave</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
    @if(session('leave_details'))
@php
$unpaidleavedata='';

        $unpaidleavedata=  session('leave_details');
    
   

    @endphp


<form id="leave-form" action="{{ url('applyleave/unpaidleavestore') }}" method="POST">
    @csrf
    <input type="hidden" name="employee_id" value="{{ $unpaidleavedata['employee_id'] }}">
    <input type="hidden" name="from_date" value="{{ $unpaidleavedata['from_date'] }}">
    <input type="hidden" name="to_date" value="{{ $unpaidleavedata['to_date'] }}">
    <input type="hidden" name="leavetype_id" value="{{ $unpaidleavedata['leavetype_id'] }}">
    <input type="hidden" name="reason" value="{{ $unpaidleavedata['reason'] }}">
</form>
@endif


@endsection

@if(session('warning'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            title: "Warning",
            text: "{{ session('warning') }}",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, Apply as Unpaid Leave",
            cancelButtonText: "No"
        }).then((result) => {
            if (result.isConfirmed) {
                // Get the existing form that you want to submit
                let form = document.getElementById('leave-form');
                
                // Append a hidden input for unpaid leave
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = "paid";  // Field name
                input.value = "no";  // Unpaid leave value
                form.appendChild(input);
                
                // Submit the form after appending the hidden input
                form.submit();
            }
        });
    });
</script>
@endif

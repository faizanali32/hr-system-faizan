@extends('layouts.master')
@section('css')
@endsection

@section('content')
<form action= "{{ url('applyleave/update/'.$return->id) }}"method="POST" >
    @csrf

    <div class="row g-6">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Edit Leave</h5>
                    <a href="{{ url('applyleave/view') }}" class="btn btn-danger" role="button">View Records</a>
                </div>

                <div class="card-body">
                  
                    <!-- Employee Details -->
                    <h5 class="card-header"></h5>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="leavetype_id" class="form-label">Leave Type</label>
                                    <select name="leavetype_id" class="form-control" required>
                                 
                                    @foreach ($leavetypes as $leavetype)
                                    <option value="{{ $leavetype->id }}" {{ $return->leavetype_id == $leavetype->id ? 'selected' : '' }}>{{ $leavetype->leave_type }}
                                    </option>
                                @endforeach
                                   
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-4">
                                
                                    <label for="leave_dates" class="form-label">Select Leave Dates</label>
                                    <input type="text" id="leave_dates" name="leave_date" class="form-control" 
                                
                                value="{{$return->leave_date}}"  required >
                            </div>
                        </div>
                    </div>

                   
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label for="reason" class="form-label">Reason</label>
                                <textarea name="reason" class="form-control text-center" rows="3" placeholder="Enter reason for Leave" required>{{$return->reason}}</textarea>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-4">
                                <label for="reason" class="form-label">Status</label>
                                <select name="leave_status" class="form-control" required>
                                    <option value="">Select Status...</option>
                                    <option value="accepted" {{ (isset($return) && $return->leave_status == 'accepted') ? 'selected' : '' }}>Accepted</option>
                                    <option value="pending" {{ (isset($return) && $return->leave_status == 'pending') ? 'selected' : '' }}>Pending</option>
                                    <option value="denied" {{ (isset($return) && $return->leave_status == 'denied') ? 'selected' : '' }}>Denied</option>
                                </select>
                                
                            </div>
                        </div>
                    </div>

                       

                    <!-- Submit Button -->
                    <div class="row">
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary">Update</button>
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

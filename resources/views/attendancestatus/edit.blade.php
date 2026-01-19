@extends('layouts.master')

@section('content')
<div class="card">
    <h5 class="card-header">Edit Status</h5>
    <div class="card-body">
        <form action="{{ url('attendancestatus/update/'.$return->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="statusname" class="form-label">Status Name</label>
                <input type="text" name="attendance_status" class="form-control" id="statusname" value="{{ $return->attendance_status }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection


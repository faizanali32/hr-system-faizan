@extends('layouts.master')

@section('content')
<div class="card">
    <h5 class="card-header">Edit Number of Allowed Leaves</h5>
    <div class="card-body">
        <form action="{{ url('allowleave/update/'.$return->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="allowleave" class="form-label">Number of Allowed Leaves</label>
                <input type="number" name="allowed_leave" class="form-control" id="allowleave" value="{{ $return->allow_leave }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection

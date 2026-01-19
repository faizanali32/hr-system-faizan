@extends('layouts.master')

@section('content')
<div class="card">
    <h5 class="card-header">Edit Deduction_type</h5>
    <div class="card-body">
        <form action="{{ url('deduction_type/update/'.$return->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="statusname" class="form-label">Deduction_type</label>
                <input type="text" name="deduction_type" class="form-control" id="statusname" value="{{ $return->deduction_type }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection


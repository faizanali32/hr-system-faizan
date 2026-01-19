@extends('layouts.master')

@section('content')
<div class="card">
    <h5 class="card-header">Edit Bonus_type</h5>
    <div class="card-body">
        <form action="{{ url('bonus_type/update/'.$return->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="statusname" class="form-label">Bonus_type</label>
                <input type="text" name="bonus_type" class="form-control" id="statusname" value="{{ $return->bonus_type }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection


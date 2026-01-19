@extends('layouts.master')
@section('css')

@endsection

@section('content')

    <form action="{{ url('relation/update/'.$return->id) }}" method="POST">
        @csrf
        <div class="row g-6">
            <!-- Form controls -->
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">Edit Relation</h5>
                    <div class="card-body">

                
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="exampleFormControlInput1" class="form-label"  >Relation</label>
                                    <input type="text" name="relation" class="form-control" 
                                    value="{{$return->relation}}" required>
                                </div>
                            </div>
                            
                        </div>
                        <button type="submit" class="btn btn-warning" >Update Record</button>

            </div>
        </div>

        <!-- Input Sizing -->




    </form>
@endsection
@section('js')
@endsection

@extends('layouts.master')

@section('css')

@endsection

@section('content')




    <form action="{{ url('deduction/store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-6">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Deduction</h5>
                    </div>

                    <div class="card-body">
                       

                        <div class="row">


<input type="hidden" name="salary_id"  value="{{ $salary_id }}">
                           

                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="leave_from" class="form-label">Deduction</label>
                                    <input type="number" id="bonus" name="deduction" class="form-control" required 
                                       placeholder="Add Amount"    >
                                </div>
                            </div>

                            
                            <div class="col-6">
                                
                            
                            <div class="mb-4">
                                <label for="" class="form-label">Deduction_type</label>
                                <select name="deduction_type_id" class="form-control" required>
                                    <option value="">Select...</option>
                                    @foreach ($deduction_types as $deduction_type)
                                    <option value="{{ $deduction_type->id }}">{{ $deduction_type->deduction_type }}
                                    </option>
                                @endforeach
                                </select>
                                
                            </div>

                            </div>
                           
                            <div class="col-6">
                                <div class="mb-4">
                                    <label for="emergency_address" class="form-label"> Reason</label>
                                    <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason.." required></textarea>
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

    
  

    <div class="container mt-5">
      

        <div class="row">
           
        

           
            <div class="col">
                <div class="card ">
                    <ul class="nav nav-tabs">
                       
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Bonus Details</h5>
                        </div>
                       
                    </ul>

                    <div class="tab-content ">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview">
                            <table class="table table-borderless">

                                <thead >
                                    <tr>
                                       
                                        <th >Bonus</th>
                                        <th >Reason</th>
                                        <th >Amount</th>
                                        <th >Delete</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($deductions as $deduction)
                                    <tr>
                                        <td class="fs-5">{{ $deduction->deduction}}</td>
                                        <td class="fs-5">{{ $deduction->reason }}</td>
                                        <td class="fs-5">{{$deduction->deduction}}</td>
                                        <td>
                                            <form action="{{ route('deduction.destroy', $deduction->id) }}" method="POST" >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </td>
                                        
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        


                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 

@endsection


@section('js')
   
@endsection

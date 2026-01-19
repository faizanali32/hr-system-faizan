@extends('layouts.master')

@section('css')
    <!-- Add any specific styles for this page -->
@endsection

@section('content')
@include('component.alert')

 <!-- Display session message if available -->
 @if(session('message'))
 <div class="alert alert-info alert-dismissible fade show" role="alert">
     {{ session('message') }}
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
 </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Employee Salaries</h5>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Basic Salary</th>
                    <th>Bonus</th>
                    <th>Unpaid Leaves</th>
                    <th>Deduction</th>
                    <th>Net Payable</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($return as $view)
                    <tr>
                        <td>{{ $view->date}}</td> 
                        <td>{{ $view->employee->firstname }} {{ $view->employee->lastname }}</td> 
                        <td>{{($view->basic_salary) }}</td> 
                        <td>
                            @if ($view->bonuses->isNotEmpty())
                                {{ $view->bonuses->sum('bonus') }}  {{-- Sum all bonuses of the employee --}}
                            @else
                                No Bonus
                            @endif
                        </td>
                        

                        <td>{{ $view->unpaid_leave }}</td> 
                        <td>
                            @if ($view->deductions->isNotEmpty())
                                {{ $view->deductions->sum('deduction') }}  {{-- Total Deductions --}}
                            @else
                                No Deduction
                            @endif
                        </td>
                        
                        <td>{{ $view->net_payable }}</td>


                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{url('bonus/create/'.$view->id)}}"><i
                                            class="bx bx-edit-alt me-1"></i> Bonus</a>
                                    <a class="dropdown-item" href="{{url('deduction/create/'.$view->id)}}"><i class="bx bx-trash me-1"></i>
                                        Deduction</a>

                                        <a class="dropdown-item" href="{{url('salary/slip/'.$view->id)}}"><i class="fas fa-file-invoice-dollar"></i>
                                            Salary Slip</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
    <!-- Add any specific JavaScript for this page -->
@endsection

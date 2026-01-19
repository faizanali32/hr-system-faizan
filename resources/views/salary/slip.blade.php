@extends('layouts.master')

@section('css')
    <!-- Add any specific styles for this page -->
@endsection

@section('content')
@include('component.alert')

<div class="container mt-4">
    <div class="card p-4">
        <h2 class="text-info border-bottom pb-2">
            <i class="fas fa-building"></i> BLS Sol
        </h2>

        <!-- Employee Details -->
        <div class="bg-info text-white p-2 mb-3">
            <i class="fas fa-user"></i> Employee Details
        </div>
        <div class="row">
            <div class="col-md-6 mt-3 mb-2">Name: <strong>{{ $return->employee->firstname }} {{ $return->employee->lastname }}</strong></div>
            <div class="col-md-6 mt-3 mb-2">Department: <strong>{{ $return->employee->department->department_name }}</strong></div>
            <div class="col-md-6 mb-2">Designation: <strong>{{ $return->employee->designation->jobtitle }}</strong></div>
            <div class="col-md-6 mb-2">Salary Month: <strong>{{ $return->date }}</strong></div>
        </div>

        <!-- Contact Details -->
        <div class="bg-info text-white p-2 mt-3 mb-3">
            <i class="fas fa-address-book"></i> Contact Details
        </div>
        <div class="row">
            <div class="col-md-6 mt-3 mb-2">Contact No: <strong>{{ $return->employee->contact_number }}</strong></div>
            <div class="col-md-6 mt-3 mb-2">Emergency No: <strong>{{ $return->employee->emergency_contact }}</strong></div>
            <div class="col-md-6 mb-2">Official Email: <strong>{{ $return->employee->email }}</strong></div>
        </div>

        <div class="row">
            <!-- Salary Details -->
            <div class="col-6">
                <div class="bg-info text-white p-2 mt-3 border-bottom pb-2">
                    <i class="fas fa-money-bill-wave"></i> Salary Details
                </div>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th>Basic Payment</th>
                            <td>{{ $return->employee->salary }}</td>
                        </tr>
                        <tr>
                            <th>Bonus</th>
                            @php $totalBonus = 0; @endphp
                            @foreach($return->bonuses as $bonus)
                                @php $totalBonus += $bonus->bonus; @endphp
                            @endforeach
                            <td>{{ $totalBonus }}</td>
                        </tr>
                        <tr>
                            <th>Type of Bonus</th>
                            <td>
                                @foreach($return->bonuses as $bonus)
                                    {{ $bonus->bonus_type->bonus_type }}<br>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>Total Bonus</th>
                            <td>{{ $totalBonus }}</td>
                        </tr>
                        <tr>
                            <th>Total Salary</th>
                            <td>{{ $return->employee->salary + $totalBonus }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Deductions -->
            <div class="col-6">
                <div class="bg-info text-white p-2 mt-3 border-bottom pb-2">
                    <i class="fas fa-coins"></i> Deductions
                </div>
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th>Basic Payment</th>
                            <td>{{ $return->employee->salary }}</td>
                        </tr>
                        <tr>
                            <th>Deduction</th>
                            @php $totalDeduction = 0; @endphp
                            @foreach($return->deductions as $deduction)
                                @php $totalDeduction -= $deduction->deduction; @endphp
                            @endforeach
                            <td>{{ $totalDeduction }}</td>
                        </tr>
                        <tr>
                            <th>Type of Deduction</th>
                            <td>
                                @foreach($return->deductions as $deduction)
                                    {{ $deduction->deduction_type->deduction_type }}<br>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>Total Deduction</th>
                            <td>{{ $totalDeduction }}</td>
                        </tr>
                        <tr>
                            <th>Salary after Deduction</th>
                            <td>{{ $return->employee->salary + $totalBonus - $totalDeduction }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
@endsection

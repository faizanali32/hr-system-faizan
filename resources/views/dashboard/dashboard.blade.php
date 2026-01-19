@extends('layouts.master')
@section('css')
@endsection

@section('content')
  
    <div class="row">
        <div class="col-xxl-8 mb-6 order-0">
            <div class="card">
                <div class="d-flex align-items-start row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary mb-3">Welcome back,</h5>
                            <h3 class="card-title text-primary mb-3">
                                {{ auth()->user()->name }}! 👋
                            </h3>
                            <p class="mb-3">
                                Here’s what’s happening today at your Company:
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-6">
                            <img src="../assets/img/illustrations/man-with-laptop.png" height="175" class="scaleX-n1-rtl"
                                alt="View Badge User" />
                        </div>
                    </div>
                </div>
            </div>
        </div><div class="d-flex justify-content-center">
    <div class="row w-100" style="max-width: 1200px;">
        <!-- Card 1 -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between mb-4">
                        <div class="avatar flex-shrink-0">
                            <img src="../assets/img/icons/unicons/chart-success.png" class="rounded" alt="Total Employees">
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ url('/employee/view') }}">View In Detail</a>
                            </div>
                        </div>
                    </div>
                    <p class="">Total Employees</p>
                    <h2 class="card-title text-center mb-3">{{ $employeeCount }}</h2>
                    <small class="text-success fw-medium">Company-wide as of {{ now()->toDateString() }}</small>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between mb-4">
                        <div class="avatar flex-shrink-0">
                            <img src="../assets/img/icons/unicons/wallet-info.png" class="rounded" alt="Attendance">
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ url('/attendance/view') }}">View More</a>
                            </div>
                        </div>
                    </div>
                    <p class="">Employees Present Today</p>
                    <h2 class="card-title text-center mb-3">{{ $presentToday }}</h2>
                    <small class="text-info fw-medium">As of {{ now()->toDateString() }}</small>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between mb-4">
                        <div class="avatar flex-shrink-0">
                            <img src="../assets/img/icons/unicons/paypal.png" alt="paypal" class="rounded" />
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ url('/allowleave/view') }}">Details</a>
                            </div>
                        </div>
                    </div>
                    <p class="">Leaves Allowed In 1 Month </p>
<h2 class="card-title text-center mb-3">{{ $leavesAllowed }}</h2>

                    <small class="text-warning fw-medium">Includes casual + sick leaves</small>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-lg-3 col-md-6 col-sm-6 mb-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between mb-4">
                        <div class="avatar flex-shrink-0">
                            <img src="../assets/img/icons/unicons/cc-primary.png" alt="Credit Card"
                                        class="rounded" />
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded text-muted"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ url('/officetime/view') }}">View</a>
                            </div>
                        </div>
                    </div>
                   <p class="">Office Timings</p>
<h4 class="card-title text-center mt-2">
    {{ \Carbon\Carbon::parse($officeTiming->entry_time)->format('h:i A') }} - 
    {{ \Carbon\Carbon::parse($officeTiming->exit_time)->format('h:i A') }}
</h4>
<small class="text-primary fw-medium ">With 1 Hour Break</small>


                </div>
            </div>
        </div>
    </div>
</div>



        <!-- Total Revenue -->
        <div class="col-12 col-xxl-8 order-2 order-md-3 order-xxl-2 mb-6">
    <div class="card">
        <div class="row row-bordered g-0">
            <div class="col-lg-8">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">HR Overview</h5>
                        <small class="text-muted">This month's summary</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-4">
                        <div class="d-flex align-items-center">
                            <span class="avatar-initial rounded-2 bg-label-primary me-3">
                                <i class="bx bx-user-plus bx-lg text-primary"></i>
                            </span>
                            <div>
                                <h6 class="mb-0">{{ $newHires }}</h6>
                                <small>New Hires</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="avatar-initial rounded-2 bg-label-danger me-3">
                               
                            </span>
                           
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="avatar-initial rounded-2 bg-label-success me-3">
                                <i class="bx bx-group bx-lg text-success"></i>
                            </span>
                            <div>
                                <h6 class="mb-0">{{ $employeeCount }}</h6>
                                <small>Total Employees</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optional Mini Chart Placeholder -->
            <div class="col-lg-4 d-flex align-items-center justify-content-center">
                <div id="hrSummaryChart" style="min-height: 150px;">
                  
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-md-8 col-lg-12 col-xxl-4 order-3 order-md-2">
            <div class="row">
                <div class="col-6 mb-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between mb-4">
                                <div class="avatar flex-shrink-0">
                                    <img src="../assets/img/icons/unicons/paypal.png" alt="paypal" class="rounded" />
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded text-muted"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                        <a class="dropdown-item" href="{{ url('/applyleave/view') }}">View</a>
                                        
                                    </div>
                                </div>
                            </div>
                            <p class="mb-1">Applied Leaves</p>
                            <h4 class="card-title mb-3">{{ $appliedLeaves }}</h4>
                            <small class="text-danger fw-medium">Awaiting admin approval</small>
                           
                        </div>
                    </div>
                </div>
                <div class="col-6 mb-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between mb-4">
                                <div class="avatar flex-shrink-0">
                                    <img src="../assets/img/icons/unicons/cc-primary.png" alt="Credit Card"
                                        class="rounded" />
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded text-muted"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                        <a class="dropdown-item" href="{{ url('/applyleave/leavestatus') }}">View</a>
                                       
                                    </div>
                                </div>
                            </div>
                            <p class="mb-1">Employees on Leave Today</p>
                            <h4 class="card-title mb-3">{{ $employeesOnLeaveToday }}</h4>
                            <small class="text-primary fw-medium">On leave as of {{ now()->toDateString() }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-12 mb-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-sm-row flex-column gap-10">
                                <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                                    <div class="card-title mb-6">
                                        <h5 class="text-nowrap mb-1">Monthly Attendance Report of Employees</h5>
                                        <br>
                                        <span class="badge bg-label-warning">{{ now()->format('F Y') }}</span>
                                    </div>
                                      <div class="mt-sm-auto">
                        <span class="text-success d-block fw-medium">Present Days: {{ $presentCount }}</span>
                        <br>
                        <span class="text-info d-block fw-medium">Paid Leaves: {{ $paidLeaves }}</span>
                         <br>
                        <span class="text-danger d-block fw-medium">Unpaid Leaves: {{ $unpaidLeaves }}</span>
                         <br>
                        <h4 class="mt-2 mb-0">Total Leaves Taken: {{ $paidLeaves + $unpaidLeaves }}</h4>
                    </div>
                                </div>
                                <div id="profileReportChart"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row gy-4">
    <!-- Department Statistics -->
    <div class="col-md-6 col-lg-4 col-xl-4 order-0">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h5 class="mb-1">Department Statistics</h5>
                <p class="card-subtitle text-muted">Employees by department</p>
            </div>
            <div class="card-body pt-3">
                <ul class="list-unstyled mb-0">
                    @foreach ($departmentStats as $dept)
                        <li class="d-flex align-items-center mb-4">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-building-house"></i>
                                </span>
                            </div>
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $dept->department_name }}</h6>
                                    <small class="text-muted">{{ $dept->employees_count }} employees</small>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $dept->employees_count }}</h6>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Net Salary Overview -->
    <div class="col-md-6 col-lg-4 order-1">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h5 class="mb-1">Net Salaries Overview</h5>
                <p class="card-subtitle text-muted">Monthly Salaries Overview</p>
            </div>
            <div class="card-body pt-3" style="max-height: 300px; overflow-y: auto;">
                <ul class="list-unstyled mb-0">
                    @foreach ($netSalaries as $item)
                        <li class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-medium">{{ $item['name'] }}</span>
                                <strong class="text-dark">Rs {{ number_format($item['net_salary'], 2) }}</strong>
                            </div>
                            <small class="text-muted d-block">Generated: {{ \Carbon\Carbon::parse($item['date'])->format('d M Y') }}</small>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ url('/salary/view') }}" class="btn btn-primary btn-sm mt-6 w-100">View All Salaries</a>
            </div>
        </div>
    </div>

    <!-- Recent Salary Transactions -->
    <div class="col-md-6 col-lg-4 order-2">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h5 class="mb-1">Recent Salary Transactions</h5>
                <p class="card-subtitle text-muted">Recently Paid Salaries</p>
            </div>
            <div class="card-body pt-3">
                <ul class="list-unstyled mb-0">
                    @foreach ($netSalaries as $item)
                        <li class="d-flex align-items-center mb-4">
                            <div class="avatar flex-shrink-0 me-3">
                                <img src="{{ asset('assets/img/icons/unicons/wallet.png') }}" alt="Salary" class="rounded" />
                            </div>
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <small class="d-block fw-medium">{{ $item['name'] }}</small>
                                    <span class="text-muted">Paid Salary</span>
                                </div>
                                <div class="text-end">
                                    <h6 class="fw-normal text-success mb-0">Rs {{ number_format($item['net_salary'], 2) }}</h6>
                                    <small class="text-muted" style="font-size: 12px;">
                                        {{ \Carbon\Carbon::parse($item['date'])->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ url('/salary/view') }}" class="btn btn-primary btn-sm mt-2 w-100">View All Recently Paid Salaries</a>
            </div>
        </div>
    </div>
</div>
    @endsection
    @section('js')
    @endsection

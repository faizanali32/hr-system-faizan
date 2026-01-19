<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default"
    data-assets-path="assets" data-template="vertical-menu-template-free" data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Demo : Dashboard - Analytics | Sneat - Bootstrap Dashboard</title>
    <meta name="description" content="" />


    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
</head>

<body>


    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
            <a href="/dashboard" class="app-brand-link">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('assets/img/favicon/logo.webp') }}" alt="BLS Logo" width="40" height="32">

                                  </span>
                <span class="ms-2 text-xl font-semibold ">
                    
                    <span style="color:#4abdeb">BLS</span>
                    <span style="color: #fb7304">Solutions</span>
                </span>
                
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
            </a>
        </div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">
            <!-- Dashboards -->
            <li class="menu-item active open">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-home-smile"></i>
                    <div class="text-truncate" data-i18n="Dashboards">Employee Managment</div>
                </a>
                <ul class="menu-sub">
                    <!-- Role -->


                    <!-- View -->
                    <li class="menu-item">
                        <a href="{{ url('/employee/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">Employees</div>
                        </a>
                    </li>

                    <!-- Create -->
                    <li class="menu-item">
                        <a href="{{ url('/employee/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Add employee</div>
                        </a>
                    </li>



                    <!-- Leave -->
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <div class="text-truncate" data-i18n="Leave">Leave Management</div>
                        </a>
                        <ul class="menu-sub">

                            <li class="menu-item">
                                <a href="{{ url('/applyleave/create') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Apply leave</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ url('/applyleave/view') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Approve leave</div>
                                </a>
                            </li>

                            <li class="menu-item">
                                <a href="{{ url('/applyleave/leavestatus') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Leave status</div>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <div class="text-truncate" data-i18n="Leave">Attendance Management</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="{{ url('/attendance/create') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Add Attendance</div>
                                </a>
                            </li>

                            <li class="menu-item">
                                <a href="{{ url('/attendance/view') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">View Attendance</div>
                                </a>
                            </li>


                            <li class="menu-item">
                                <a href="{{ url('/officetime/view') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Office Timings</div>
                                </a>
                            </li>


                        </ul>
                    </li>


                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <div class="text-truncate" data-i18n="Leave">Salary Management</div>
                        </a>
                        <ul class="menu-sub">

                            <li class="menu-item">
                                <a href="{{ url('/salary/salarygenerate') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Generate salaries</div>
                                </a>
                            </li>

                            <li class="menu-item">
                                <a href="{{ url('/salary/view') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">View salaries</div>
                                </a>
                            </li>


                        </ul>
                    </li>
                </ul>
            </li>
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Settings
                </span></li>

            <li class="menu-item active open" id="sidebar-settings">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="bx bx-cog bx-md me-3"></i>
                    <div class="text-truncate" data-i18n="Dashboards">Setting</div>
                </a>
                <ul class="menu-sub">

                    <li class="menu-item active">
                        <a href="{{ url('/role/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Role">Role</div>
                        </a>
                    </li>

                    <li class="menu-item active">
                        <a href="{{ url('/permissions/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Role">Permission</div>
                        </a>
                    </li>

                    <li class="menu-item active">
                        <a href="{{ url('/users/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Role">Users</div>
                        </a>
                    </li>

                    <!-- Status -->
                    <li class="menu-item">
                        <a href="{{ url('/status/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Status">Employee Status</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <div class="text-truncate" data-i18n="Analytics">Designation</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="{{ url('/designation/view') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="View">View</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ url('designation/create') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Create">Create</div>
                                </a>
                            </li>
                    </li>
                </ul>

            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Analytics">Attendance Status</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ url('/attendancestatus/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('/attendancestatus/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Analytics">Employment Type</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ url('/employment_type/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('/employment_type/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Designation">Leave_type</div>
                </a>
                <ul class="menu-sub">

                    <li class="menu-item">
                        <a href="{{ url('/leavetype/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a href="{{ url('leavetype/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Analytics">Bonus_type</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ url('/bonus_type/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('/bonus_type/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Analytics">Deduction_type</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ url('/deduction_type/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('/deduction_type/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="menu-item">
                <a href="{{ url('/allowleave/view') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Status">Allowed_leaves</div>
                </a>
            </li>

            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Analytics">Department</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ url('/department/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('/department/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Analytics">Relation</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ url('/relation/view') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="View">View</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('/relation/create') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Create">Create</div>
                        </a>
                    </li>
                </ul>
            </li>




            </li>
        </ul>
        </li>



        </ul>
    </aside>


    <!-- Scripts -->
    
        <script>
    document.addEventListener('DOMContentLoaded', function () {
        const settingsLink = document.querySelector('#header-settings-link');
        if (settingsLink) {
            settingsLink.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.getElementById('sidebar-settings');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });

                    // Optionally add 'open' class if it's toggleable
                    target.classList.add('open');
                }
            });
        }
    });
</script>

        
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>

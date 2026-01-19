<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplyleaveController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\EmploymentController;
use App\Http\Controllers\JobapplicationController;
use App\Http\Controllers\RelationController;
use App\Http\Controllers\LeavetypeController;
use App\Http\Controllers\JobController;
use App\Models\Applyleave;
use App\Http\Controllers\OfficetimeController;
use App\Http\Controllers\AttendanceStatusController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\AllowLeaveController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\BonusTypeController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\DeductionTypeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Models\Attendance;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Auth::routes();



Route::get('/', function () {
    if (Auth::check()) {
        return view('dashboard.dashboard');
    }
    return view('auth.login'); 
});

Route::get('/dashboard', [HomeController::class,'dashboards']);




// Middleware to ensure authentication
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');


Route::middleware('auth')->prefix('employee')->group(function () {
Route::get('/create', [EmployeeController::class,'create']);
Route::post('/store', [EmployeeController::class,'store']);

Route::get('/view', [EmployeeController::class,'index'])->name('employee.view');
Route::get('/edit/{id}', [EmployeeController::class,'edit']);
Route::post('/edit/{id}', [EmployeeController::class,'update']);
Route::get('/delete/{id}', [EmployeeController::class, 'destroy'])->name('employee.delete');
Route::get('/detail/{id}', [EmployeeController::class, 'show'])->name('employee.detail');

});


Route::middleware('auth')->prefix('designation')->group(function () {
Route::get('/create', [SettingController::class,'create']);
Route::post('/store', [SettingController::class,'store']);
Route::get('/view', [SettingController::class,'view'])->name('designation.view');
Route::get('/edit/{id}', [SettingController::class,'edit']);
Route::post('/update/{id}', [SettingController::class,'update']);
Route::get('/delete/{id}', [SettingController::class, 'destroy']);


});

Route::middleware('auth')->prefix('status')->group(function () {
Route::get('/create', [StatusController::class,'create']);
Route::post('/store', [StatusController::class,'store']);
Route::get('/view', [StatusController::class,'view']);
Route::get('/edit/{id}', [StatusController::class,'edit']);
Route::post('/update/{id}', [StatusController::class,'update']);
Route::get('/delete/{id}', [StatusController::class, 'destroy']);


});

Route::middleware('auth')->prefix('employment_type')->group(function () {
    Route::get('/create', [EmploymentController::class,'create']);
    Route::post('/store', [EmploymentController::class,'store']);
    Route::get('/view', [EmploymentController::class,'view']);
    Route::get('/edit/{id}', [EmploymentController::class,'edit']);
    Route::post('/update/{id}', [EmploymentController::class,'update']);
    Route::get('/delete/{id}', [EmploymentController::class, 'destroy']);
    
    
    });

    Route::middleware('auth')->prefix('department')->group(function () {
        Route::get('/create', [DepartmentController::class,'create']);
        Route::post('/store', [DepartmentController::class,'store']);
        Route::get('/view', [DepartmentController::class,'view']);
        Route::get('/edit/{id}', [DepartmentController::class,'edit']);
        Route::post('/update/{id}', [DepartmentController::class,'update']);
        Route::get('/delete/{id}', [DepartmentController::class, 'destroy']);
        
        
        });

        Route::middleware('auth')->prefix('relation')->group(function () {
            Route::get('/create', [RelationController::class,'create']);
            Route::post('/store', [RelationController::class,'store']);
            Route::get('/view', [RelationController::class,'view']);
            Route::get('/edit/{id}', [RelationController::class,'edit']);
            Route::post('/update/{id}', [RelationController::class,'update']);
            Route::get('/delete/{id}', [RelationController::class, 'destroy']);
            
            
            });

            Route::middleware('auth')->prefix('leavetype')->group(function () {
                Route::get('/create', [LeavetypeController::class,'create']);
                Route::post('/store', [LeavetypeController::class,'store']);
                Route::get('/view', [LeavetypeController::class,'view']);
                Route::get('/edit/{id}', [LeavetypeController::class,'edit']);
                Route::post('/update/{id}', [LeavetypeController::class,'update']);
                Route::get('/delete/{id}', [LeavetypeController::class, 'destroy']);
                });


                Route::middleware('auth')->prefix('applyleave')->group(function () {
                    Route::get('/create', [ApplyleaveController::class,'create']);
                    Route::post('/store', [ApplyleaveController::class,'store']);
                    Route::post('/unpaidleavestore', [ApplyleaveController::class,'unpaidleavestore']);
                    Route::get('/view', [ApplyleaveController::class,'view']);
                    Route::get('/edit/{id}', [ApplyleaveController::class,'edit']);
                    Route::post('/update/{id}', [ApplyleaveController::class,'update']);
                    Route::get('/delete/{id}', [ApplyleaveController::class, 'destroy']);
                    Route::get('/leavestatus', [ApplyleaveController::class, 'status']);
                    Route::post('/approve', [ApplyleaveController::class,'leaveapprove']);
                    Route::post('/deny', [ApplyleaveController::class,'leavedeny']);
                  
                    });

                    Route::middleware('auth')->prefix('jobs')->group(function () {
                        Route::get('/create', [JobController::class,'create']);
                        Route::post('/store', [JobController::class,'store']);
                        Route::get('/view', [JobController::class,'view']);
                        Route::get('/edit/{id}', [JobController::class,'edit']);
                        Route::post('/update/{id}', [JobController::class,'update']);
                        Route::get('/delete/{id}', [JobController::class, 'destroy']);
                        });

                        Route::middleware('auth')->prefix('jobapplication')->group(function () {
                            Route::get('/create', [JobapplicationController::class,'create']);
                            Route::post('/store', [JobapplicationController::class, 'store']);

                            Route::get('/view', [JobapplicationController::class,'view']);
                            Route::get('/edit/{id}', [JobapplicationController::class,'edit']);
                            Route::post('/update/{id}', [JobapplicationController::class,'update']);
                            Route::get('/delete/{id}', [JobapplicationController::class, 'destroy']);

                        });
                            Route::middleware('auth')->prefix('officetime')->group(function () {
                                Route::get('/create', [OfficetimeController::class,'create']);
                                Route::post('/store', [OfficetimeController::class, 'store']);
    
                                Route::get('/view', [OfficetimeController::class,'view']);
                                Route::get('/edit/{id}', [OfficetimeController::class,'edit']);
                                Route::post('/update/{id}', [OfficetimeController::class,'update']);
                                Route::get('/delete/{id}', [OfficetimeController::class, 'destroy']);
        
                            });
                   
                            Route::middleware('auth')->prefix('attendancestatus')->group(function () {
                                Route::get('/create', [AttendanceStatusController::class,'create']);
                                Route::post('/store', [AttendanceStatusController::class, 'store']);
    
                                Route::get('/view', [AttendanceStatusController::class,'view']);
                                Route::get('/edit/{id}', [AttendanceStatusController::class,'edit']);
                                Route::post('/update/{id}', [AttendanceStatusController::class,'update']);
                                Route::get('/delete/{id}', [AttendanceStatusController::class, 'destroy']);
        
                            });

                            Route::middleware('auth')->prefix('attendance')->group(function () {
                                Route::get('/create', [AttendanceController::class,'create']);
                                Route::post('/store', [AttendanceController::class, 'store']);
                                Route::get('/view', [AttendanceController::class,'view']);
                                Route::get('/delete/{id}', [AttendanceController::class,'destroy']);
        
                            });

                            Route::middleware('auth')->prefix('salary')->group(function () {
                                Route::get('/salarygenerate', [SalaryController::class, 'salarygenerate']);
                                Route::get('/view', [SalaryController::class,'view']);
                                Route::get('/slip/{id}', [SalaryController::class,'slip']);
                            });

                            Route::middleware('auth')->prefix('allowleave')->group(function () {
                                Route::get('/create', [AllowLeaveController::class, 'create']);
                                Route::post('/store', [AllowLeaveController::class, 'store']);
                                
                                Route::get('/view', [AllowLeaveController::class,'view']);
                                Route::get('/edit/{id}', [AllowLeaveController::class,'edit']);
                                Route::post('/update/{id}', [AllowLeaveController::class,'update']);
                                Route::get('/delete/{id}', [AllowLeaveController::class, 'destroy']);
                            });
                            
                            
                            Route::middleware('auth')->prefix('bonus_type')->group(function () {
                                Route::get('/create', [BonusTypeController::class, 'create']);
                                Route::post('/store', [BonusTypeController::class, 'store']);
                                
                                Route::get('/view', [BonusTypeController::class,'view']);
                                Route::get('/edit/{id}', [BonusTypeController::class,'edit']);
                                Route::post('/update/{id}', [BonusTypeController::class,'update']);
                                Route::get('/delete/{id}', [BonusTypeController::class, 'destroy']);
                            });
                            

                            Route::middleware('auth')->prefix('bonus')->group(function () {
                                Route::get('/create/{salary_id}', [BonusController::class, 'create']);
                                Route::post('/store', [BonusController::class, 'store']);
                                Route::delete('/delete/{id}', [BonusController::class, 'destroy'])->name('bonus.destroy');
                             
                            });

                            Route::middleware('auth')->prefix('deduction_type')->group(function () {
                                Route::get('/create', [DeductionTypeController::class, 'create']);
                                Route::post('/store', [DeductionTypeController::class, 'store']);
                                
                                Route::get('/view', [DeductionTypeController::class,'view']);
                                Route::get('/edit/{id}', [DeductionTypeController::class,'edit']);
                                Route::post('/update/{id}', [DeductionTypeController::class,'update']);
                                Route::get('/delete/{id}', [DeductionTypeController::class, 'destroy']);
                            });
                            
                            Route::middleware('auth')->prefix('deduction')->group(function () {
                                Route::get('/create/{salary_id}', [DeductionController::class, 'create']);
                                Route::post('/store', [DeductionController::class, 'store']);
                                Route::delete('/delete/{id}', [DeductionController::class, 'destroy'])->name('deduction.destroy');

                            });
                            
                            Route::middleware('auth')->prefix('role')->group(function () {
                                Route::get('/create', [RoleController::class, 'create']);
                                Route::post('/store', [RoleController::class, 'store']);
                                
                                Route::get('/view', [RoleController::class,'view']);
                                
                                Route::get('/edit/{id}', [RoleController::class, 'edit']);
                                Route::post('/update/{id}', [RoleController::class,'update']);

                                Route::get('/delete/{id}', [RoleController::class, 'destroy']);

                            });
            
                            Route::middleware('auth')->prefix('permissions')->group(function () {
                                Route::get('/create', [PermissionController::class, 'create']);
                                Route::post('/store', [PermissionController::class, 'store']);
                                
                                Route::get('/view', [PermissionController::class,'view']);
                                Route::get('/edit/{id}', [PermissionController::class,'edit']);
                                Route::post('/update/{id}', [PermissionController::class,'update']);
                                Route::get('/delete/{id}', [PermissionController::class, 'destroy']);

                            });


                            Route::middleware('auth')->prefix('users')->group(function () {
                               
                                Route::get('/view', [UserController::class,'view']);
                                Route::get('/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
                                Route::post('/update/{id}', [UserController::class,'update']);
                                Route::get('/delete/{id}', [UserController::class, 'destroy']);

                            });
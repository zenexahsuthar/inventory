<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\hrms\AdminController;
use App\Http\Controllers\hrms\EmployeeController;
use App\Http\Controllers\hrms\AuthController;
use App\Http\Middleware\hrms\authedAdmin;
use App\Http\Middleware\hrms\authedEmployee;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    return redirect(route('hrms.admin.dashboard'));
});
Route::get('restricted', function () {
    return view('hrms.restricted');
})->name("restricted");
Route::prefix('admin')->middleware("authedAdmin")->controller(AdminController::class)->group(function(){
    Route::get("dashboard","dashboard")->name("admin.dashboard");
    Route::any("profile","profile")->name("admin.profile");
    Route::any("attendance","Attendance")->name("admin.attendance");
    Route::prefix("configuration")->group(function(){
        Route::get('/', function () {
            return redirect(route('hrms.admin.salary_config'));
        })->name("admin.configuration");
        Route::any("salary","salaryConfig")->name("admin.salary_config");
        Route::any("holiday","offdayConfig")->name("admin.offday_config");
        Route::any("department","departmentConfig")->name("admin.department_config");
        Route::any("shift","shiftConfig")->name("admin.shift_config");
        Route::any("leave","leaveConfig")->name("admin.leave_config");
    });
    Route::prefix("payroll")->group(function(){
        Route::any("/","payroll")->name("admin.payroll");
        Route::get("proceed/{id}","proceed_payroll")->name("admin.proceed_payroll");
    });
    Route::prefix("reports")->group(function(){
        Route::get('/', function () {
            return redirect(route('hrms.admin.salary_config'));
        })->name("admin.reports");
    });
    Route::prefix("employee")->group(function(){
        Route::any("","employee")->name("admin.employee");
         Route::prefix("manage/{user_id}")->group(function()
         {
             Route::any("details","manageEmployee")->name("admin.employee.manage");
             Route::post("password-change","employeeChangePassword")->name("admin.employee.change-password");
             Route::any("attendance","employeeAttendance")->name("admin.employee.manage.attendance");
             Route::any("salary-structure","employeeSalaryStructure")->name("admin.employee.manage.salary-structure");
             Route::any("document","employeeDocument")->name("admin.employee.manage.document");
             Route::any("folder/{id}","employeeFolderInfo")->name("admin.employee.manage.folder");
             Route::get("document/download/{doc_id}","documentDownload")->name("admin.employee.manage.download");
             Route::get("leave","employeeLeave")->name("admin.employee.manage.leave");
             Route::get("salary-slip","employeeSalarySlip")->name("admin.employee.manage.salary_slip");
         }
        );
    });
});
Route::prefix('employee')->middleware("authedEmployee")->controller(EmployeeController::class)->group(function(){
Route::get("dashboard","dashboard")->name("employee.dashboard");
Route::any("profile","profile")->name("employee.profile");
Route::any("leave","leave")->name("employee.leave");
Route::any("attendance","Attendance")->name("employee.attendance");
Route::get("post-attendance/{type}","postAttendance")->name("employee.postattendance");
Route::any("documents","Documents")->name("employee.Documents");
Route::any("payroll","payroll")->name("employee.payroll");
Route::any("folder/{id}","FolderInfo")->name("employee.folder");
Route::any("folder/{id}/download/{doc_id}","download")->name("employee.download");
});


    // Route::prefix('auth')->controller(AuthController::class)->group(function(){
    //     Route::any("","Login")->name("auth");
    // });   


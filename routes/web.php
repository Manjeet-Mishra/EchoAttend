
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    AdminController,
    AttendanceController,
    WhatsAppController,
    OrganisationController,
    SuperAdminController,
    LeaveController,
    ReportController,
    Admin\CalManageController,
    ManagerController,
    EmployeeAttendanceController
};
use App\Http\Controllers\EmployeeSiteVisitController;
use App\Http\Controllers\Admin\EmployeeRoutineController;
use App\Http\Controllers\ConveyanceController;
use App\Http\Controllers\Auth\RegisteredUserController;



/*
|--------------------------------------------------------------------------
| 🌍 PUBLIC ROUTES (No Login Required)
|--------------------------------------------------------------------------
*/

// OTP Verification
Route::get('/verify-otp',[RegisteredUserController::class,'showOtpForm'])->name('verify.otp');
Route::post('/verify-otp',[RegisteredUserController::class,'verifyOtp'])->name('verify.otp.post');
Route::post('/resend-otp',[RegisteredUserController::class,'resendOtp'])->name('verify.otp.resend');

// Home Page
Route::view('/', 'index')->name('home');

// Organisation Registration
Route::controller(OrganisationController::class)->group(function () {
    Route::get('/organisation/register', 'create')->name('organisation.register');
    Route::post('/organisation/register', 'store')->name('organisation.register.submit');
});

// WhatsApp Testing
Route::view('/send-whatsapp', 'test-whatsapp')->name('whatsapp.form');
Route::post('/send-whatsapp', [WhatsAppController::class, 'sendTestMessage'])->name('whatsapp.send');

// Auth
require __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| 🚪 DASHBOARD REDIRECT (Role Based)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
    'admin' => redirect()->route('admin.dashboard'),
    'manager' => redirect()->route('manager.dashboard'),
    'employee' => redirect()->route('employee.attendance'),
    'accountant' => redirect()->route('employee.attendance'),
    'super_admin' => redirect()->route('super.dashboard'),
    default => abort(403),
};
})->middleware(['auth','verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| 👤 PROFILE (All Logged Users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/profile','edit')->name('profile.edit');
    Route::patch('/profile','update')->name('profile.update');
    Route::delete('/profile','destroy')->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| 🚗 CONVEYANCE (All Logged Users)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified'])
->prefix('convenience')
->controller(ConveyanceController::class)
->group(function(){

    Route::post('/save','store')->name('convenience.save');
    Route::post('/item/add','addItem')->name('convenience.item.add');
    Route::delete('/item/{id}','deleteItem')->name('convenience.item.delete');
    Route::post('/submit/{id}','submitRequest')->name('convenience.submit');
    Route::get('/my-requests','myRequests')->name('convenience.myRequests');
    Route::get('/view/{id}','viewRequest')->name('convenience.view');
    Route::get('/all-requests','allRequests')->name('convenience.allRequests');
});

// Static Conveyance Forms
Route::middleware(['auth','verified'])->prefix('convenience')->group(function(){
    Route::view('/tour','convenience.tour')->name('convenience.tour');
    Route::view('/local','convenience.form')->name('convenience.local');
    Route::view('/vehicle','convenience.form')->name('convenience.vehicle');
});


/*
|--------------------------------------------------------------------------
| 🏢 ADMIN ROUTES (Everything Admin Related)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    /*
    |--------------------------------------------------
    | Dashboard
    |--------------------------------------------------
    */
    Route::get('/dashboard', [AdminController::class,'dashboard'])
        ->name('dashboard');


    /*
    |--------------------------------------------------
    | Employee Management + Leave
    |--------------------------------------------------
    */
    Route::controller(AdminController::class)->group(function () {

        Route::get('/employees','employees')->name('employees');
        Route::get('/employees/{user}/edit','editEmployee')->name('employees.edit');
        Route::patch('/employees/{user}','updateEmployee')->name('employees.update');

        Route::patch('/approve/{user}','approveEmployee')->name('approve');
        Route::delete('/reject/{user}','reject')->name('reject');

        Route::patch('/employees/{user}/role','updateRole')->name('updateRole');

        Route::patch('/leave/approve/{id}','approveLeave')->name('leave.approve');
        Route::patch('/leave/reject/{id}','rejectLeave')->name('leave.reject');

        Route::get('/notifications','notifications')->name('notifications');
        Route::patch('/notifications/{id}/read','markNotificationRead')->name('notifications.read');
        Route::patch('/notifications/read-all','markAllNotificationsRead')->name('notifications.readAll');

        Route::get('/profile','profile')->name('profile');

        Route::get('/frozen-list','frozenList')->name('freezeList');
        Route::post('/freeze/{id}','freezeEmployee')->name('freeze');
        Route::post('/unfreeze/{id}','unfreezeEmployee')->name('unfreeze');

        // Settings
        Route::get('/settings','settings')->name('settings');
    });


    /*
    |--------------------------------------------------
    | Manager Management
    |--------------------------------------------------
    */
    Route::get('/managers',[AdminController::class,'managers'])
        ->name('managers');

    Route::get('/managers/{id}/edit',[AdminController::class,'editManager'])
        ->name('manager.edit');

    Route::post('/managers/{id}/update',[AdminController::class,'updateAssignments'])
        ->name('manager.updateAssignments');


    /*
    |--------------------------------------------------
    | Employee Routine
    |--------------------------------------------------
    */
    Route::get('/employee-routine',
        [EmployeeRoutineController::class,'index']
    )->name('employeeRoutine');

    Route::get('/employee-routine/{id}',
        [EmployeeRoutineController::class,'show']
    )->name('employeeRoutine.show');


    /*
    |--------------------------------------------------
    | Attendance Management
    |--------------------------------------------------
    */
    Route::controller(AttendanceController::class)->group(function () {

        Route::get('/employee/attendance/history','history')
            ->name('employee.attendance.history');

        Route::post('/attendance-action','attendanceAction')
            ->name('employee.attendance.action');

        Route::put('/attendance/{id}/update','update')
            ->name('attendance.update');
    });


    /*
    |--------------------------------------------------
    | Reports
    |--------------------------------------------------
    */
    Route::controller(ReportController::class)
        ->prefix('reports')
        ->name('reports.')
        ->group(function () {

            Route::get('/','index')->name('index');

            Route::get('/attendance/download','downloadAttendance')
                ->name('attendance.download');

            Route::get('/attendance/view','viewAttendance')
                ->name('attendance.view');

            Route::get('/checkinout/download','downloadCheckInOut')
                ->name('checkinout.download');

            Route::get('/checkinout/view','viewCheckInOut')
                ->name('checkinout.view');
    });


    /*
    |--------------------------------------------------
    | Calendar Management
    |--------------------------------------------------
    */
    Route::controller(CalManageController::class)
        ->prefix('manage/calendar')
        ->name('calmanage.')
        ->group(function () {

            Route::get('/','index')->name('index');
            Route::post('/store','store')->name('store');
            Route::post('/update/{id}','update')->name('update');
            Route::delete('/delete/{id}','destroy')->name('destroy');
            Route::post('/reset','reset')->name('reset');
            Route::delete('/undo/{id}','undoLast')->name('undo');
    });


    /*
    |--------------------------------------------------
    | Static Pages
    |--------------------------------------------------
    */
    Route::view('/manage','admin.manage')->name('manage');

});


/*
|--------------------------------------------------------------------------
| 👨‍💼 MANAGER ROUTES (All Manager Related)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified','role:manager'])
->prefix('manager')
->group(function(){

    Route::get('/dashboard',[ManagerController::class,'dashboard'])->name('manager.dashboard');
    Route::post('/attendance-action',[ManagerController::class,'attendanceAction'])->name('manager.attendance.action');

    Route::get('/attendance',[ManagerController::class,'teamAttendance'])->name('manager.attendance');
    Route::get('/attendance/history',[ManagerController::class,'teamAttendanceHistory'])->name('manager.attendance.history');

    Route::get('/team',[ManagerController::class,'team'])->name('manager.team');
    Route::get('/leaves',[ManagerController::class,'teamLeaves'])
    ->name('manager.leaves');
    Route::patch('/leave/{id}/approve',[ManagerController::class,'approveLeave'])->name('manager.leave.approve');
    Route::patch('/leave/{id}/reject',[ManagerController::class,'rejectLeave'])->name('manager.leave.reject');

    Route::get('/conveyance',[ManagerController::class,'conveyanceIndex'])->name('manager.conveyance.index');
    Route::post('/conveyance/{id}/approve',[ManagerController::class,'approveConveyance'])->name('manager.conveyance.approve');
    Route::post('/conveyance/{id}/reject',[ManagerController::class,'rejectConveyance'])->name('manager.conveyance.reject');

    Route::get('/employee-routine',[ManagerController::class,'index'])->name('manager.routine');
    Route::get('/employee-routine/{id}',[ManagerController::class,'employeeRoutine'])->name('manager.routine.show');

    Route::get('/site-data',[ManagerController::class,'siteData'])->name('manager.site-data');
});

/*
|--------------------------------------------------------------------------
| 💰 ACCOUNTANT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified','role:accountant'])
    ->prefix('accountant')
    ->name('accountant.')
    ->group(function(){

        Route::get('/conveyance', [App\Http\Controllers\ConveyanceController::class, 'accountantIndex'])
            ->name('conveyance');

        Route::post('/conveyance/{id}/approve', [App\Http\Controllers\ConveyanceController::class, 'accountantApprove'])
            ->name('conveyance.approve');

        Route::post('/conveyance/{id}/reject', [App\Http\Controllers\ConveyanceController::class, 'accountantReject'])
            ->name('conveyance.reject');

        Route::post('/conveyance/{id}/paid', [App\Http\Controllers\ConveyanceController::class, 'markPaid'])
            ->name('conveyance.paid');
});


/*
|--------------------------------------------------------------------------
| 👨‍💻 EMPLOYEE ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified','role:employee,manager,accountant'])
->prefix('employee')
->group(function(){

    Route::get('/attendance',[AttendanceController::class,'show'])->name('employee.attendance');
    Route::post('/attendance-action',[AttendanceController::class,'attendanceAction'])->name('employee.attendance.action');
    Route::post('/absent',[AttendanceController::class,'markAbsent'])->name('employee.absent');
    Route::get('/attendance/history',[AttendanceController::class,'history'])->name('employee.attendance.history');

    Route::get('/leave-application',[LeaveController::class,'create'])->name('employee.leave.form');
    Route::post('/leave-application',[LeaveController::class,'store'])->name('leave.store');

    Route::view('/leave-history','admin.employee.leave_history')->name('employee.leave.history');

    Route::get('/site-history',[EmployeeSiteVisitController::class,'index'])->name('employee.site_history');

    // ✅ ADD HERE (same group)
    Route::get('/conveyance-history',
        [ConveyanceController::class,'employeeHistory']
    )->name('employee.conveyance.history');

});


/*
|--------------------------------------------------------------------------
| 👑 SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified','role:super_admin'])
->get('/super-dashboard',[SuperAdminController::class,'index'])
->name('super.dashboard');


/*
|--------------------------------------------------------------------------
| ✅ UNIFIED CHECKIN / CHECKOUT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified','role:admin,employee,manager,accountant'])
->post('/check-in',[EmployeeSiteVisitController::class,'checkIn'])->name('checkin');

Route::middleware(['auth','verified','role:admin,employee,manager,accountant'])
->post('/check-out',[EmployeeSiteVisitController::class,'checkOut'])->name('checkout');

Route::middleware(['auth','verified','role:admin,employee,manager,accountant'])
->post('/attendance/action',[AttendanceController::class,'attendanceAction'])->name('attendance.action');


/*
|--------------------------------------------------------------------------
| 🔍 DEBUG
|--------------------------------------------------------------------------
*/

Route::get('/test-log',function(){
    \Log::info('Laravel log test at '.now());
    return '✅ Log test written successfully';
});

Route::get('/conveyance/pdf/{id}', [ConveyanceController::class,'downloadPdf'])
    ->name('conveyance.pdf');
    
    Route::get('/employee/conveyance/pdf/{id}',
[ConveyanceController::class,'downloadPdf'])
->name('employee.conveyance.pdf');



<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CocurricularController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\SchoolRegistrationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {

    Route::get('/schools/register', [SchoolRegistrationController::class, 'create'])->name('schools.create');
    Route::post('/schools/register', [SchoolRegistrationController::class, 'store'])->name('schools.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/dashboard/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/dashboard/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/dashboard/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/dashboard/users/assign-teacher', [UserController::class, 'assignTeacher'])->name('users.assignTeacher');
    Route::get('/dashboard/users/{user}/id-card', [UserController::class, 'idCard'])->name('users.idCard');

    Route::get('/dashboard/academics', [AcademicController::class, 'index'])->name('academics.index');
    Route::post('/dashboard/academics/generate-timetable', [AcademicController::class, 'generateTimetable'])->name('academics.generateTimetable');

    Route::get('/dashboard/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('/dashboard/finance/accounts', [FinanceController::class, 'storeAccount'])->name('finance.storeAccount');
    Route::post('/dashboard/finance/payments', [FinanceController::class, 'storePayment'])->name('finance.storePayment');

    Route::get('/dashboard/cocurricular', [CocurricularController::class, 'index'])->name('cocurricular.index');
    Route::post('/dashboard/cocurricular/teams', [CocurricularController::class, 'storeTeam'])->name('cocurricular.storeTeam');

    Route::get('/superadmin', [SuperAdminController::class, 'index'])->name('superadmin.index');
    Route::post('/superadmin/schools/{school}/operate', [SuperAdminController::class, 'operateSchool'])->name('superadmin.operateSchool');
    Route::post('/superadmin/clear-context', [SuperAdminController::class, 'clearContext'])->name('superadmin.clearContext');
    Route::post('/superadmin/schools/admins', [SuperAdminController::class, 'storeSchoolAdmin'])->name('superadmin.storeSchoolAdmin');
});

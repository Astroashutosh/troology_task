<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);



Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::middleware('role:Admin')->group(function () {

        Route::get('/users', [AdminController::class, 'users']);
        Route::post('/assign-role', [AdminController::class, 'assignRole']);
    Route::get('/all-teams', [AdminController::class, 'allTeams']);
    Route::get('/all-projects', [AdminController::class, 'allProjects']);
 

    });


    Route::middleware('role:Team Leader')->group(function () {

        Route::get('/teams', [TeamController::class, 'index']);
        Route::post('/teams', [TeamController::class, 'store']);
        Route::delete('/teams/{id}', [TeamController::class, 'destroy']);

        Route::post('/teams/{id}/add-member', [TeamController::class, 'addMember']);
        Route::post('/teams/{team}/remove-member/{user}', [TeamController::class, 'removeMember']);
        Route::put('/teams/{id}', [TeamController::class, 'update']);
        Route::get('/projects', [ProjectController::class, 'index']);
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::put('/projects/{id}', [ProjectController::class, 'update']);
        Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

    });

    Route::middleware('role:Member')->group(function () {

       Route::get('/my-projects', function () {

    $projects = auth()->user()->teams->flatMap->projects;

    return view('member.projects', compact('projects'));

});

    });

});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuestionController;

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/action-plans', [HomeController::class, 'actionPlans'])->name('action.plans');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Routes questions (protégées par auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
});

// Routes admin (protégées)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/students', [HomeController::class, 'students'])->name('admin.students');
    Route::get('/students/{id}/edit', [HomeController::class, 'editStudent'])->name('admin.students.edit');
    Route::put('/students/{id}', [HomeController::class, 'updateStudent'])->name('admin.students.update');
    Route::get('/action-plans', [HomeController::class, 'adminActionPlans'])->name('admin.action.plans');
    Route::get('/action-plans/create', [HomeController::class, 'createActionPlan'])->name('admin.action.plans.create');
    Route::post('/action-plans', [HomeController::class, 'storeActionPlan'])->name('admin.action.plans.store');
    Route::get('/action-plans/{id}/edit', [HomeController::class, 'editActionPlan'])->name('admin.action.plans.edit');
    Route::put('/action-plans/{id}', [HomeController::class, 'updateActionPlan'])->name('admin.action.plans.update');
    Route::delete('/action-plans/{id}', [HomeController::class, 'deleteActionPlan'])->name('admin.action.plans.delete');
    Route::get('/informations', [HomeController::class, 'adminInformations'])->name('admin.informations');
    Route::get('/informations/create', [HomeController::class, 'createInformation'])->name('admin.informations.create');
    Route::post('/informations', [HomeController::class, 'storeInformation'])->name('admin.informations.store');
    Route::get('/informations/{id}/edit', [HomeController::class, 'editInformation'])->name('admin.informations.edit');
    Route::put('/informations/{id}', [HomeController::class, 'updateInformation'])->name('admin.informations.update');
    Route::delete('/informations/{id}', [HomeController::class, 'deleteInformation'])->name('admin.informations.delete');
    
    // Routes questions admin
    Route::get('/questions', [QuestionController::class, 'index'])->name('admin.questions');
    Route::get('/questions/{id}/answer', [QuestionController::class, 'answer'])->name('admin.questions.answer');
    Route::post('/questions/{id}/answer', [QuestionController::class, 'storeAnswer'])->name('admin.questions.storeAnswer');
    Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])->name('admin.questions.delete');
});

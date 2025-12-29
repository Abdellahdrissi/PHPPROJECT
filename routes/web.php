<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfesseurController,
    GroupeController,
    SalleController,
    ModuleController,
    SeanceController
};

use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/groupes', [GroupeController::class, 'index']);
Route::get('/groupes/create', [GroupeController::class, 'create']);
Route::post('/groupes', [GroupeController::class, 'store']);
Route::delete('/groupes/{id}', [GroupeController::class, 'destroy']);
Route::get('/modules', [ModuleController::class, 'index']);
Route::get('/modules/create', [ModuleController::class, 'create']);
Route::post('/modules', [ModuleController::class, 'store']);
Route::delete('/modules/{id}', [ModuleController::class, 'destroy']);
Route::get('/salles', [SalleController::class, 'index']);
Route::get('/salles/create', [SalleController::class, 'create']);
Route::post('/salles', [SalleController::class, 'store']);
Route::delete('/salles/{id}', [SalleController::class, 'destroy']);
Route::get('/seances', [SeanceController::class, 'index']);
Route::get('/seances/create', [SeanceController::class, 'create']);
Route::post('/seances', [SeanceController::class, 'store']);
Route::delete('/seances/{id}', [SeanceController::class, 'destroy']);

Route::resource('professeurs', ProfesseurController::class);
Route::resource('groupes', GroupeController::class);
Route::resource('salles', SalleController::class);
Route::resource('modules', ModuleController::class);
Route::resource('seances', SeanceController::class);
Route::get('/emploi-du-temps', [SeanceController::class, 'emploiDuTemps']);
Route::get('/seances-json', function () {
    return \App\Models\Seance::all()->map(function ($s) {
        return [
            'title' => 'Module #' . $s->module_id,
            'start' => $s->date . 'T' . $s->heure_debut,
        ];
    });
});
Route::get('/planning-calendrier', function () {
    return view('seances.calendrier');
});


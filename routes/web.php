<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\AvanceController;
use App\Http\Controllers\InformeController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/main', [MainController::class, 'index'])->name('main');
Route::get('/proyecto/{id}', [ProyectoController::class, 'show'])->name('proyecto.show');

// Carga de Avances (Simple, Múltiple + AJAX)
Route::get('/proyecto/{id}/avance-carga', [AvanceController::class, 'create'])->name('avance.carga');
Route::post('/avance-carga/simple', [AvanceController::class, 'storeSimple'])->name('avance.store.simple');
Route::get('/proyecto/{id}/avance-carga-multiple', [AvanceController::class, 'createMultiple'])->name('avance.carga.multiple');
Route::post('/avance-carga/multiple', [AvanceController::class, 'storeMultiple'])->name('avance.store.multiple');
Route::post('/avance-carga/extension-estado', [AvanceController::class, 'extensionEstado'])->name('avance.ext.estado');
Route::post('/avance-carga/extension-actividad', [AvanceController::class, 'extensionActividad'])->name('avance.ext.actividad');

// Ver Avances Cargados y Eliminar
Route::get('/proyecto/{id}/avances-cargados', [AvanceController::class, 'index'])->name('avances.cargados');
Route::get('/proyecto/{id}/avances-cargados-2', [AvanceController::class, 'indexReadOnly'])->name('avances.cargados2');
Route::get('/proyecto/{id}/avance/{idAv}/eliminar', [AvanceController::class, 'destroy'])->name('avance.eliminar');

// Ver Informes de Avance
Route::get('/proyecto/{id}/informes', [InformeController::class, 'index'])->name('informes.cargados');

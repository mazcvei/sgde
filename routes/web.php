<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\AdvanceduiController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\BasicuiController;
use App\Http\Controllers\ChartsController;
use App\Http\Controllers\ComponentsController;
use App\Http\Controllers\ElementsController;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\IconsController;
use App\Http\Controllers\MapsController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\WidgetsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DepartamentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Models\Document;

// use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('', [Controller::class, 'index']);
require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('logout', [AuthenticatedSessionController::class, 'destroy'])
            ->name('logout');

    Route::get('mi-perfil', [DashboardsController::class, 'profile'])->name('profile');
    Route::put('actualizar-perfil', [DashboardsController::class, 'updateProfile'])->name('profile.update');
    Route::get('/', [DashboardsController::class, 'index'])->name('home');

    Route::get('departamentos', [DepartamentController::class, 'index'])->name('departaments.index');
    Route::get('nuevo-departamento', [DepartamentController::class, 'create'])->name('departament.create');
    Route::post('guardar-departamento', [DepartamentController::class, 'store'])->name('departament.store');
    Route::get('editar-departamento/{departament}', [DepartamentController::class, 'edit'])->name('departament.edit');
    Route::put('actualizar-departamento/{departament}', [DepartamentController::class, 'update'])->name('departament.update');
    Route::delete('eliminar-departamento/{departament}', [DepartamentController::class, 'destroy'])->name('departament.destroy');


    Route::get('mis-documentos',[DocumentController::class, 'myDocuments'])->name('documents.my');
    Route::get('nuevo-documento',[DocumentController::class, 'create'])->name('document.create');
    Route::post('guardar-documento',[DocumentController::class, 'store'])->name('document.store');
    Route::get('ver-documento/{document}',[DocumentController::class, 'show'])->name('document.show');
    Route::get('editar-documento/{document}',[DocumentController::  class, 'edit'])->name('document.edit');
    Route::put('actualizar-documento/{document}',[DocumentController::class, 'update'])->name('document.update');
    Route::delete('eliminar-documento/{document}',[DocumentController::class, 'destroy'])->name('document.destroy');

    Route::get('/descargar-documento/{document}', [DocumentController::class, 'download'])
    ->name('document.download');
    

    Route::middleware(['isAdmin'])->group(function () {
        Route::get('empleados', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('empleado/{employee}', [EmployeeController::class, 'show'])->name('employee.show');
        Route::get('nuevo-empleado', [EmployeeController::class, 'create'])->name('employee.create');
        Route::post('guardar-empleado', [EmployeeController::class, 'store'])->name('employee.store');
        Route::get('editar-empleado/{employee}', [EmployeeController::class, 'edit'])->name('employee.edit');
        Route::put('actualizar-empleado/{employee}', [EmployeeController::class, 'update'])->name('employee.update');
        Route::delete('eliminar-empleado/{employee}', [EmployeeController::class, 'destroy'])->name('employee.destroy');
        Route::get('documentos/{user}', [DocumentController::class, 'documentsEmployee'])->name('documents.employee');
        Route::get('documentos/', [DocumentController::class, 'index'])->name('documents.index');

        Route::get('categorias', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('categoria/{category}', [CategoryController::class, 'show'])->name('category.show');
        Route::get('nueva-categoria', [CategoryController::class, 'create'])->name('category.create');
        Route::post('guardar-categoria', [CategoryController::class, 'store'])->name('category.store');
        Route::get('editar-categoria/{category}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::put('actualizar-categoria/{category}', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('eliminar-categoria/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
    });

   
});

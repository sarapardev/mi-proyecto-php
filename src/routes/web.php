<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\Routes;
use App\Http\Controllers\UserController;



Route::get('/', [UserController::class, 'index'])->name('user.index');


Route::view('/', 'landing.index')-> name('index');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/contenido', 'landing.contenido')-> name('contenido');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

use App\Models\Employee;

Route::get('/crear-empleado', function () {
    $employee = Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Juan',
        'emp_lastname' => 'Garcia',
        'emp_birth_date' => '1990-05-15',
        'emp_hire_date' => '2020-03-01',
        'salary' => 25000,
    ]);

    return $employee;
});

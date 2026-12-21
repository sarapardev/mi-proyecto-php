<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Models\Employee;
use App\Http\Controllers\RecursoController;
    use App\Http\Controllers\ProductController;


Route::get('/', [UserController::class, 'index'])->name('user.index');

//quito el de index normal
//Route::view('/', 'landing.index')-> name('index');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/contenido', 'landing.contenido')-> name('contenido');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');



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

Route::get('/create', [UserController::class, 'create'])->name('user.create');

Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');



Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [
        
RecursoController::class, 'createForUser'
        
])->name('recursos.createForUser');

Route::get('/usersWithResources', [
                
UserController::class, 'usersWithResources'
                
])->name('users.withResources');

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])
    ->name('employees.byId');

Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');

Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');

Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])
    ->name('employees.born');




Route::resource('product', ProductController::class);


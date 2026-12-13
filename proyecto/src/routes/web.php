<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\StudentController;

Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');

Route::view('/home', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();

    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Juan',
        'emp_lastname' => 'Pérez García',
        'emp_birth_date' => '1990-05-15',
        'emp_hire_date' => '2024-01-10',
        'salary' => 1850.50,
    ]);

    return 'Empleado creado';
});

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [
        RecursoController::class, 'createForUser'
        ])->name('recursos.createForUser');

Route::get('/usersWithResources', [
                UserController::class, 'usersWithResources'
                ])->name('users.withResources');
                

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');

//Para EXAMEN
Route::get('/students/by-id', [StudentController::class, 'byId'])->name('students.by-id');
Route::get('/students/by-lastname', [StudentController::class, 'byLastName'])->name('students.by-lastname');
Route::get('/students/filter-letter', [StudentController::class, 'lastNameStartsWith'])->name('students.filter-letter');
Route::get('/students/filter-lastnames', [StudentController::class, 'inLastNames'])->name('students.filter-lastnames');

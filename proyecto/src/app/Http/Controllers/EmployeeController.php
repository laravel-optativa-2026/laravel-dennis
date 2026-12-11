<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Listado por ID ascendente
    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();
        $titulo = 'Empleados por ID';

        return view('employees.index', compact('employees', 'titulo'));
    }

    // Listado por apellidos y, si empatan, por nombre
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
                             ->orderBy('emp_firstname')
                             ->get();
        $titulo = 'Empleados por apellidos y nombre';

        return view('employees.index', compact('employees', 'titulo'));
    }

    // Subconjunto: apellidos que empiezan por "A"
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'LIKE', 'A%')
                             ->orderBy('emp_lastname')
                             ->orderBy('emp_firstname')
                             ->get();
        $titulo = 'Apellidos que empiezan por A';

        return view('employees.index', compact('employees', 'titulo'));
    }

    // Subconjunto: nacidos en 1990
    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
                             ->orderBy('emp_lastname')
                             ->orderBy('emp_firstname')
                             ->get();
        $titulo = 'Nacidos en 1990';

        return view('employees.index', compact('employees', 'titulo'));
    }
}

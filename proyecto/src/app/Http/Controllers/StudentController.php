<?php

namespace App\Http\Controllers;
use App\Models\Students;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
      public function byId()
    {
        $students = Students::orderBy('stu_id')->get();
        $titulo = 'Estudiantes por ID';

        return view('students.index', compact('students', 'titulo'));
    }

     public function byLastName()
    {
        $students = Students::orderBy('stu_lastname')
                             ->orderBy('stu_firstname')
                             ->get();
        $titulo = 'Estudiantes por apellidos y nombre';

        return view('students.index', compact('students', 'titulo'));
    }

    public function lastNameStartsWith()
    {
        $students = Students::where('stu_lastname', 'LIKE', '?%')
                             ->orderBy('stu_lastname')
                             ->orderBy('stu_firstname')
                             ->get();
        $titulo = 'Apellidos que empiezan por ?';

        return view('students.index', compact('students', 'titulo'));
    }

    public function inLastNames()
    {
        $students = Students::where('stu_lastname', 'LIKE', '?,?,?')
                             ->orderBy('stu_lastname')
                             ->get();
        $titulo = 'Apellidos solo';

        return view('students.index', compact('students', 'titulo'));
    }

    public function consulta1()
    {
        $students = Students::orderBy('stu_id', 'desc')
                             ->get();
        $titulo = 'Estudiantes ordenados por ID descendente';

        return view('students.index', compact('students', 'titulo'));
    }

    public function consulta2()
    {
        $students = Students::orderBy('stu_lastname', 'asc')
                            ->orderBy('stu_firstname', 'asc')
                             ->get();
        $titulo = 'Estudiantes ordenados por apellidos';

        return view('students.index', compact('students', 'titulo'));
    }

    public function consulta3()
    {
        $students = Students::where('stu_lastname', 'LIKE', 'M%')
                             ->orderBy('stu_lastname', 'asc')
                             ->orderBy('stu_firstname', 'asc')
                             ->get();
        $titulo = 'Estudiantes con apellidos que empiezan por M';

        return view('students.index', compact('students', 'titulo'));
    }

    public function consulta4()
    {
        $students = Students::whereIn('stu_lastname', ['Gil', 'Molina', 'Ortega'])
                             ->orderBy('stu_lastname', 'asc')
                             ->orderBy('stu_firstname', 'asc')
                             ->get();
        $titulo = 'Estudiantes con apellidos Gil, Molina o Ortega';

        return view('students.index', compact('students', 'titulo'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::all();

        return view('users.index', compact('usuarios'));
    }

    public function create()
    {
        // Forma 1: crear el objeto y asignar las propiedades una a una
        $user = new User();
        $user->name = 'María García';
        $user->email = 'mgarcia@example.com';
        $user->password = Hash::make('123456');
        $user->age = 30;
        $user->address = 'Calle Mayor 1';
        $user->zipCode = 28080;
        $user->save();

        // Forma 2: asignación masiva con create() (usa el $fillable del modelo)
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'jperez@example.com',
            'password' => Hash::make('password'),
            'age' => 25,
            'address' => 'Calle Falsa 123',
            'zipCode' => 28080,
        ]);

        User::create([
            'name' => 'José Flores',
            'email' => 'jflores@example.com',
            'password' => Hash::make('flores'),
            'age' => 25,
            'address' => 'Calle Falsa 123',
            'zipCode' => 28080,
        ]);

        return redirect()->route('user.index');
    }

    public function filter()
    {
        $usuarios = User::where('age', '>=', 18)
                        ->where('zipCode', '=', 28080)
                        ->get();

        return view('users.index', compact('usuarios'));
    }

    public function usersWithResources()
    {
        $usuarios = User::with('recursos')
                        ->has('recursos')
                        ->get();
    
        return view('users.withResources', compact('usuarios'));
    }
}

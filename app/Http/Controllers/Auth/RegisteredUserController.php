<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Analyst;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:analyst'],
            'password' => ['required', 'confirmed', 'min:7'],
            'indicador' => ['required', 'string', 'max:255', 'unique:analyst'],
            'gerencia' => ['required', 'string', 'max:255'],
        ]);

        // Create analyst record
        Analyst::create([
            'indicador' => $request->indicador,
            'nombre' => $request->name,
            'email' => $request->email,
            'gerencia' => $request->gerencia,
            'firma' => null,
            'clave' => Hash::make($request->password),
            'registro_inicio_sesion' => null,
        ]);

        return redirect('/login');
    }
}

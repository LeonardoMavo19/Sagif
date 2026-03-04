<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Analyst;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsuariosController extends Controller
{
    public function index()
    {
        $users = Analyst::with('roles')->get();
        $roles = Role::all();
        return view('usuarios', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:analyst',
            'password' => 'required|string|min:8',
            'indicador' => 'nullable|string|max:255',
            'gerencia' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create the user
        $user = Analyst::create([
            'indicador' => $request->indicador,
            'nombre' => $request->name,
            'email' => $request->email,
            'gerencia' => $request->gerencia,
            'clave' => Hash::make($request->password),
            'firma' => null,
            'registro_inicio_sesion' => null,
        ]);

        // Assign roles if provided
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    public function edit($id)
    {
        $user = Analyst::with('roles')->findOrFail($id);
        $roles = Role::all();
        return view('usuarios.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = Analyst::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:analyst,email,' . $id,
            'indicador' => 'nullable|string|max:255',
            'gerencia' => 'nullable|string|max:255',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ];

        // Add password validation only if password is being changed
        if ($request->has('password') && !empty($request->password)) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updateData = [
            'nombre' => $request->name,
            'email' => $request->email,
            'indicador' => $request->indicador,
            'gerencia' => $request->gerencia,
        ];

        // Update password if provided
        if ($request->has('password') && !empty($request->password)) {
            $updateData['clave'] = Hash::make($request->password);
        }

        $user->update($updateData);

        // Update roles
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    public function destroy($id)
    {
        $user = Analyst::findOrFail($id);

        // Remove all roles before deleting
        $user->roles()->detach();

        $user->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado exitosamente');
    }
}

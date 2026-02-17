<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class CrudUserController extends Controller
{
    /**
     * Listado de usuarios
     */
    public function index()
    {
        try {
            $users = User::latest()->paginate(10);

            Log::info('Listado de usuarios accedido', [
                'admin_id' => auth()->id(),
            ]);

            return view('admin.users.index', compact('users'));

        } catch (Throwable $e) {

            Log::error('Error al listar usuarios', [
                'admin_id' => auth()->id(),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            abort(500, 'Error al cargar usuarios.');
        }
    }

    /**
     * Formulario crear usuario
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Guardar nuevo usuario
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'phone'    => 'nullable|string|max:20',
                'role'     => 'required|in:admin,user',
                'address'  => 'nullable|string',
            ]);

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'phone'    => $request->phone,
                'role'     => $request->role,
                'address'  => $request->address,
            ]);

            Log::info('Usuario creado', [
                'admin_id' => auth()->id(),
                'user_id'  => $user->id,
                'email'    => $user->email,
            ]);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Usuario creado correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al crear usuario', [
                'admin_id' => auth()->id(),
                'data'     => $request->except('password'),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al crear el usuario.');
        }
    }

    /**
     * Formulario editar usuario
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, User $user)
    {
        try {
            $request->validate([
                'name'     => 'required|string|max:255',
                'password' => 'nullable|string|min:6|confirmed',
                'phone'    => 'nullable|string|max:20',
                'role'     => 'required|in:admin,user',
                'address'  => 'nullable|string',
            ]);

            $data = $request->only([
                'name', 'email', 'phone', 'role', 'address'
            ]);

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            Log::info('Usuario actualizado', [
                'admin_id' => auth()->id(),
                'user_id'  => $user->id,
            ]);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Usuario actualizado correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al actualizar usuario', [
                'admin_id' => auth()->id(),
                'user_id'  => $user->id,
                'data'     => $request->except('password'),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar el usuario.');
        }
    }

    /**
     * Eliminar usuario
     */
    public function destroy(User $user)
    {
        try {
            if ($user->orders()->count() > 0) {

                Log::warning('Intento de eliminar usuario con órdenes', [
                    'admin_id' => auth()->id(),
                    'user_id'  => $user->id,
                ]);

                return redirect()
                    ->back()
                    ->with('error', 'No se puede eliminar un usuario con órdenes registradas.');
            }

            $user->delete();

            Log::info('Usuario eliminado', [
                'admin_id' => auth()->id(),
                'user_id'  => $user->id,
            ]);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Usuario eliminado correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al eliminar usuario', [
                'admin_id' => auth()->id(),
                'user_id'  => $user->id,
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error al eliminar el usuario.');
        }
    }
}

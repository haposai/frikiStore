<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CrudBrandController extends Controller
{
    /**
     * Listado de marcas
     */
    public function index()
    {
        try {
            $brands = Brand::latest()->paginate(10);

            Log::info('Listado de marcas accedido', [
                'user_id' => auth()->id(),
            ]);

            return view('admin.brands.index', compact('brands'));

        } catch (Throwable $e) {

            Log::error('Error al listar marcas', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            abort(500, 'Ocurrió un error al cargar las marcas.');
        }
    }

    /**
     * Formulario para crear marca
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Guardar nueva marca
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:255|unique:brands,name',
                'description' => 'nullable|string',
            ]);

            $brand = Brand::create([
                'name'        => $request->name,
                'slug'        => Str::slug($request->name),
                'description' => $request->description,
            ]);

            Log::info('Marca creada', [
                'user_id'  => auth()->id(),
                'brand_id' => $brand->id,
                'name'     => $brand->name,
            ]);

            return redirect()
                ->route('admin.brands.index')
                ->with('success', 'Marca creada correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al crear marca', [
                'user_id' => auth()->id(),
                'data'    => $request->all(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al crear la marca.');
        }
    }

    /**
     * Formulario de edición
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Actualizar marca
     */
    public function update(Request $request, Brand $brand)
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:255|unique:brands,name,' . $brand->id,
                'description' => 'nullable|string',
            ]);

            $brand->update([
                'name'        => $request->name,
                'slug'        => Str::slug($request->name),
                'description' => $request->description,
            ]);

            Log::info('Marca actualizada', [
                'user_id'  => auth()->id(),
                'brand_id' => $brand->id,
            ]);

            return redirect()
                ->route('admin.brands.index')
                ->with('success', 'Marca actualizada correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al actualizar marca', [
                'user_id'  => auth()->id(),
                'brand_id' => $brand->id,
                'data'     => $request->all(),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar la marca.');
        }
    }

    /**
     * Eliminar marca
     */
    public function destroy(Brand $brand)
    {
        try {
            if ($brand->products()->count() > 0) {

                Log::warning('Intento de eliminar marca con productos asociados', [
                    'user_id'  => auth()->id(),
                    'brand_id' => $brand->id,
                ]);

                return redirect()
                    ->back()
                    ->with('error', 'No se puede eliminar una marca con productos asociados.');
            }

            $brand->delete();

            Log::info('Marca eliminada', [
                'user_id'  => auth()->id(),
                'brand_id' => $brand->id,
            ]);

            return redirect()
                ->route('admin.brands.index')
                ->with('success', 'Marca eliminada correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al eliminar marca', [
                'user_id'  => auth()->id(),
                'brand_id' => $brand->id,
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error al eliminar la marca.');
        }
    }
}

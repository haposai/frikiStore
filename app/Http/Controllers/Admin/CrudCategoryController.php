<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CrudCategoryController extends Controller
{
    /**
     * Listado de categorías
     */
    public function index()
    {
        try {
            $categories = Category::latest()->paginate(10);

            Log::info('Listado de categorías accedido', [
                'user_id' => auth()->id(),
            ]);

            return view('admin.categories.index', compact('categories'));
        } catch (Throwable $e) {

            Log::error('Error al listar categorías', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            abort(500, 'Ocurrió un error al cargar las categorías.');
        }
    }

    /**
     * Formulario para crear categoría
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Guardar nueva categoría
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:255|unique:categories,name',
                'description' => 'nullable|string',
            ]);

            $category = Category::create([
                'name'        => $request->name,
                'slug'        => Str::slug($request->name),
                'description' => $request->description,
            ]);

            Log::info('Categoría creada', [
                'user_id'     => auth()->id(),
                'category_id' => $category->id,
                'name'        => $category->name,
            ]);

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Categoría creada correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al crear categoría', [
                'user_id' => auth()->id(),
                'data'    => $request->all(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al crear la categoría.');
        }
    }

    /**
     * Formulario de edición
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Actualizar categoría
     */
    public function update(Request $request, Category $category)
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
                'description' => 'nullable|string',
            ]);

            $category->update([
                'name'        => $request->name,
                'slug'        => Str::slug($request->name),
                'description' => $request->description,
            ]);

            Log::info('Categoría actualizada', [
                'user_id'     => auth()->id(),
                'category_id' => $category->id,
            ]);

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Categoría actualizada correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al actualizar categoría', [
                'user_id'     => auth()->id(),
                'category_id' => $category->id,
                'data'        => $request->all(),
                'error'       => $e->getMessage(),
                'trace'       => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar la categoría.');
        }
    }

    /**
     * Eliminar categoría
     */
    public function destroy(Category $category)
    {
        try {
            if ($category->products()->count() > 0) {

                Log::warning('Intento de eliminar categoría con productos', [
                    'user_id'     => auth()->id(),
                    'category_id' => $category->id,
                ]);

                return redirect()
                    ->back()
                    ->with('error', 'No se puede eliminar una categoría con productos asociados.');
            }

            $category->delete();

            Log::info('Categoría eliminada', [
                'user_id'     => auth()->id(),
                'category_id' => $category->id,
            ]);

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Categoría eliminada correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al eliminar categoría', [
                'user_id'     => auth()->id(),
                'category_id' => $category->id,
                'error'       => $e->getMessage(),
                'trace'       => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error al eliminar la categoría.');
        }
    }
}


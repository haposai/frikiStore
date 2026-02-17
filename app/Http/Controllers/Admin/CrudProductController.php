<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CrudProductController extends Controller
{
    /**
     * Listado de productos
     */
    public function index()
    {
        try {
            $products = Product::with(['category', 'brand'])
                ->latest()
                ->paginate(10);

            Log::info('Listado de productos accedido', [
                'admin_id' => auth()->id(),
            ]);

            return view('admin.products.index', compact('products'));

        } catch (Throwable $e) {

            Log::error('Error al listar productos', [
                'admin_id' => auth()->id(),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            abort(500, 'Error al cargar los productos.');
        }
    }

    /**
     * Formulario crear producto
     */
    public function create()
    {
        try {
            $categories = Category::orderBy('name')->get();
            $brands     = Brand::orderBy('name')->get();

            return view('admin.products.create', compact('categories', 'brands'));

        } catch (Throwable $e) {

            Log::error('Error al cargar formulario crear producto', [
                'admin_id' => auth()->id(),
                'error'    => $e->getMessage(),
            ]);

            abort(500, 'Error al cargar el formulario.');
        }
    }

    /**
     * Guardar nuevo producto
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'brand_id'    => 'required|exists:brands,id',
                'name'        => 'required|string|max:255|unique:products,name',
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'price2'      => 'nullable|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'image'       => 'nullable|image|max:2048',
                'status'      => 'required|in:active,inactive',
            ]);

            $data = $request->only([
                'category_id',
                'brand_id',
                'name',
                'description',
                'price',
                'price2',
                'stock',
                'status',
            ]);

            $data['slug'] = Str::slug($request->name);

            // Manejo de imagen (ruta simple, luego se puede mejorar)
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product = Product::create($data);

            Log::info('Producto creado', [
                'admin_id'   => auth()->id(),
                'product_id' => $product->id,
                'name'       => $product->name,
            ]);

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Producto creado correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al crear producto', [
                'admin_id' => auth()->id(),
                'data'     => $request->except('image'),
                'error'    => $e->getMessage(),
                'trace'    => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al crear el producto.');
        }
    }

    /**
     * Formulario editar producto
     */
    public function edit(Product $product)
    {
        try {
            $categories = Category::orderBy('name')->get();
            $brands     = Brand::orderBy('name')->get();

            return view('admin.products.edit', compact('product', 'categories', 'brands'));

        } catch (Throwable $e) {

            Log::error('Error al cargar formulario editar producto', [
                'admin_id'   => auth()->id(),
                'product_id' => $product->id,
                'error'      => $e->getMessage(),
            ]);

            abort(500, 'Error al cargar el formulario.');
        }
    }

    /**
     * Actualizar producto
     */
    public function update(Request $request, Product $product)
    {
        try {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'brand_id'    => 'required|exists:brands,id',
                'name'        => 'required|string|max:255|unique:products,name,' . $product->id,
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'price2'      => 'nullable|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'image'       => 'nullable|image|max:2048',
                'status'      => 'required|in:active,inactive',
            ]);

            $data = $request->only([
                'category_id',
                'brand_id',
                'name',
                'description',
                'price',
                'price2',
                'stock',
                'status',
            ]);

            $data['slug'] = Str::slug($request->name);

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product->update($data);

            Log::info('Producto actualizado', [
                'admin_id'   => auth()->id(),
                'product_id' => $product->id,
            ]);

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Producto actualizado correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al actualizar producto', [
                'admin_id'   => auth()->id(),
                'product_id' => $product->id,
                'data'       => $request->except('image'),
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar el producto.');
        }
    }

    /**
     * Eliminar producto
     */
    public function destroy(Product $product)
    {
        try {
            if ($product->orderItems()->count() > 0) {

                Log::warning('Intento de eliminar producto con ventas', [
                    'admin_id'   => auth()->id(),
                    'product_id' => $product->id,
                ]);

                return redirect()
                    ->back()
                    ->with('error', 'No se puede eliminar un producto con ventas registradas.');
            }

            $product->delete();

            Log::info('Producto eliminado', [
                'admin_id'   => auth()->id(),
                'product_id' => $product->id,
            ]);

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Producto eliminado correctamente.');

        } catch (Throwable $e) {

            Log::error('Error al eliminar producto', [
                'admin_id'   => auth()->id(),
                'product_id' => $product->id,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error al eliminar el producto.');
        }
    }
}

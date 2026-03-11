<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * Muestra todos los productos en una tabla
     */
    public function index()
    {
        // Obtener productos con sus categorías (eager loading para evitar N+1)
        $products = Product::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(15); // 15 productos por página

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     * Muestra el formulario para crear un producto nuevo
     */
    public function create()
    {
        // Obtener todas las categorías activas para el dropdown
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * Guarda el nuevo producto en la base de datos
     */
    public function store(StoreProductRequest $request)
    {
        // Los datos ya vienen validados gracias al StoreProductRequest
        $data = $request->validated();

        // Manejar la subida de imagen si existe
        if ($request->hasFile('image')) {
            // Guardar imagen en storage/app/public/products
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Crear el producto
        Product::create($data);

        // Redireccionar con mensaje de éxito
        return redirect()
            ->route('admin.products.index')
            ->with('success', '¡Producto creado exitosamente!');
    }

    /**
     * Display the specified resource.
     * Muestra los detalles de un producto específico
     */
    public function show(Product $product)
    {
        // Route model binding automático: Laravel busca el producto por ID
        $product->load('category'); // Cargar relación

        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     * Muestra el formulario para editar un producto
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * Actualiza el producto en la base de datos
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Si se sube nueva imagen
        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Guardar nueva imagen
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Actualizar el producto
        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', '¡Producto actualizado exitosamente!');
    }

    /**
     * Remove the specified resource from storage.
     * Elimina el producto de la base de datos
     */
    public function destroy(Product $product)
    {
        // Eliminar imagen asociada si existe
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Eliminar el producto
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', '¡Producto eliminado exitosamente!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    // Listar todos los productos
    public function index(): View
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Mostrar el formulario de creación
    public function create(): View
    {
        return view('products.create');
    }

    // Guardar el nuevo producto
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());
        return redirect()->route('product.index')->with('success', 'Producto creado correctamente.');
    }

    // Mostrar un producto
    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    // Mostrar el formulario de edición
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    // Actualizar el producto
    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());
        return redirect()->route('product.index')->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar un producto
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('product.index')->with('danger', 'Producto eliminado correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\ProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return ApiResponse::success(
            'Productos obtenidos exitosamente',
            $products
        );
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated())->load('category');

        return ApiResponse::success(
            'Producto creado exitosamente',
            $product,
            201
        );
    }

    public function show(Product $product)
    {
        return ApiResponse::success(
            'Producto obtenido exitosamente',
            $product->load('category')
        );
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return ApiResponse::success(
            'Producto actualizado exitosamente',
            $product->load('category')
        );
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return ApiResponse::success('Producto eliminado exitosamente');
    }
}

<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return ApiResponse::success(
            'Categorias obtenidas exitosamente',
            $categories
        );
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return ApiResponse::success(
            'Categoria creada exitosamente',
            $category,
            201
        );
    }

    public function show(Category $category)
    {
        return ApiResponse::success(
            'Categoria obtenida exitosamente',
            $category->load('products')
        );
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return ApiResponse::success(
            'Categoria actualizada exitosamente',
            $category
        );
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return ApiResponse::success('Categoria eliminada exitosamente');
    }
}

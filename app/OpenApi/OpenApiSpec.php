<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Overskull Products API',
    description: 'API REST para la gestion de productos y categorias.'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Servidor local'
)]
#[OA\Schema(
    schema: 'Category',
    required: ['id', 'name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Ropa'),
        new OA\Property(property: 'products_count', type: 'integer', example: 2),
    ]
)]
#[OA\Schema(
    schema: 'Product',
    required: ['id', 'name', 'price', 'stock', 'category_id'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Camiseta Overskull'),
        new OA\Property(property: 'description', type: 'string', example: 'Camiseta negra edicion limitada'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 89.90),
        new OA\Property(property: 'stock', type: 'integer', example: 50),
        new OA\Property(property: 'category_id', type: 'integer', example: 1),
    ]
)]
class OpenApiSpec
{
    #[OA\Get(
        path: '/api/categories',
        tags: ['Categories'],
        summary: 'Listar categorias',
        responses: [
            new OA\Response(response: 200, description: 'Listado exitoso'),
        ]
    )]
    public function listCategories(): void
    {
    }

    #[OA\Post(
        path: '/api/categories',
        tags: ['Categories'],
        summary: 'Crear categoria',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Accesorios'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Categoria creada'),
            new OA\Response(response: 422, description: 'Error de validacion'),
        ]
    )]
    public function createCategory(): void
    {
    }

    #[OA\Get(
        path: '/api/categories/{id}',
        tags: ['Categories'],
        summary: 'Ver categoria',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Categoria encontrada'),
        ]
    )]
    public function showCategory(): void
    {
    }

    #[OA\Put(
        path: '/api/categories/{id}',
        tags: ['Categories'],
        summary: 'Actualizar categoria',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Tecnologia'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Categoria actualizada'),
            new OA\Response(response: 422, description: 'Error de validacion'),
        ]
    )]
    public function updateCategory(): void
    {
    }

    #[OA\Delete(
        path: '/api/categories/{id}',
        tags: ['Categories'],
        summary: 'Eliminar categoria',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Categoria eliminada'),
        ]
    )]
    public function deleteCategory(): void
    {
    }

    #[OA\Get(
        path: '/api/products',
        tags: ['Products'],
        summary: 'Listar productos',
        responses: [
            new OA\Response(response: 200, description: 'Listado exitoso'),
        ]
    )]
    public function listProducts(): void
    {
    }

    #[OA\Post(
        path: '/api/products',
        tags: ['Products'],
        summary: 'Crear producto',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price', 'stock', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Camiseta Overskull'),
                    new OA\Property(property: 'description', type: 'string', example: 'Camiseta negra edicion limitada'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 89.90),
                    new OA\Property(property: 'stock', type: 'integer', example: 50),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Producto creado'),
            new OA\Response(response: 422, description: 'Error de validacion'),
        ]
    )]
    public function createProduct(): void
    {
    }

    #[OA\Get(
        path: '/api/products/{id}',
        tags: ['Products'],
        summary: 'Ver producto',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto encontrado'),
        ]
    )]
    public function showProduct(): void
    {
    }

    #[OA\Put(
        path: '/api/products/{id}',
        tags: ['Products'],
        summary: 'Actualizar producto',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price', 'stock', 'category_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Camiseta Overskull'),
                    new OA\Property(property: 'description', type: 'string', example: 'Camiseta negra edicion limitada'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 89.90),
                    new OA\Property(property: 'stock', type: 'integer', example: 50),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Producto actualizado'),
            new OA\Response(response: 422, description: 'Error de validacion'),
        ]
    )]
    public function updateProduct(): void
    {
    }

    #[OA\Delete(
        path: '/api/products/{id}',
        tags: ['Products'],
        summary: 'Eliminar producto',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto eliminado'),
        ]
    )]
    public function deleteProduct(): void
    {
    }
}

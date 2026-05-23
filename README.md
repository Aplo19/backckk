# Laravel API

API REST para gestion de productos y categorias.

## Requisitos

- PHP 8.2+
- Composer
- MySQL

## Instalacion

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## URLs

- API base: `http://127.0.0.1:8000/api`
- Swagger UI: `http://127.0.0.1:8000/api/docs`
- Swagger JSON: `http://127.0.0.1:8000/api/docs.json`
- Telescope: `http://127.0.0.1:8000/telescope`

## Endpoints principales

- `GET|POST /api/categories`
- `GET|PUT|DELETE /api/categories/{id}`
- `GET|POST /api/products`
- `GET|PUT|DELETE /api/products/{id}`

## Respuesta estandar

```json
{
  "success": true,
  "message": "Operacion ejecutada correctamente",
  "data": {}
}
```

```json
{
  "success": false,
  "message": "Los datos enviados no son validos.",
  "errors": {
    "name": ["El campo nombre es obligatorio."]
  }
}
```

## Extras implementados

- Validaciones con `FormRequest`
- Respuestas JSON uniformes
- Swagger con `l5-swagger`
- Observabilidad con `Laravel Telescope`
- Auditoria con `spatie/laravel-activitylog`
- Migraciones y seeders incluidos

## Estructura

- `app/Http/Controllers`: controladores CRUD
- `app/Http/Requests`: validaciones
- `app/Helpers/ApiResponse.php`: formato uniforme de respuesta
- `app/OpenApi`: definicion OpenAPI
- `database/migrations`: esquema y tablas extra
- `database/seeders`: datos iniciales

## Notas

- La configuracion actual usa MySQL en `.env`.
- Si cambias credenciales, vuelve a correr `php artisan migrate --seed`.

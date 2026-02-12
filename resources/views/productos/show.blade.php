<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <figure class="p-4">
        <img width="320" height="200"
            src="{{ imagen_url_relativa($producto->imagen) }}"/>
    </figure>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Detalle del Producto</h1>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver al listado</a>
    </div>

    <div class="card">
        <div class="card-header">
            Producto #{{ $producto->id }}: {{ $producto->nombre }}
        </div>
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
            <p><strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}</p>
            <p><strong>Tienda:</strong> {{ $producto->tienda->nombre }}</p>
            <p><strong>Proveedor:</strong> {{ $producto->proveedor->nombre }}</p>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">Editar</a>

            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Borrar</button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

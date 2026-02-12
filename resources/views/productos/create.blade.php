<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Crear Producto</h1>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver al listado</a>
    </div>


    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" id="descripcion">{{ old('descripcion') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" class="form-control" name="precio" id="precio" value="{{ old('precio') }}" required>
        </div>

        <div class="mb-3">
            <label for="tienda_id" class="form-label">Tienda</label>
            <select class="form-select" name="tienda_id" id="tienda_id" required>
                <option value="">-- Selecciona una tienda --</option>
                @foreach($tiendas as $tienda)
                    <option value="{{ $tienda->id }}" {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                        {{ $tienda->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="proveedore_id" class="form-label">Proveedor</label>
            <select class="form-select" name="proveedore_id" id="proveedore_id" required>
                <option value="">-- Selecciona un proveedor --</option>
                @foreach($proveedores as $proveedor)
                    <option value="{{ $proveedor->id }}" {{ old('proveedore_id') == $proveedor->id ? 'selected' : '' }}>
                        {{ $proveedor->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mt-6 mb-4">
                <label for="imagen" class="floating-label">
                    <span>Imagen:</span>
                    <input class="file-input" type="file" id="imagen"
                    name="imagen" value="{{ old('imagen') }}">
                </label>
            </div>

        <button type="submit" class="btn btn-success">Crear Producto</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

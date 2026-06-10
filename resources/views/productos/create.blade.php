@extends('layouts.app.app')

@section('title', 'Crear Nuevo Producto')

@section('content')
<style>
    :root {
        --container-width: 750px;
    }
</style>

<div class="py-2">
    <div class="mb-4">
        <a href="{{ route('productos.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1 opacity-75 hover-opacity-100">
            <i class="bi bi-arrow-left"></i> Volver al Listado de Productos
        </a>
    </div>

    <div class="mb-4">
        <h3 class="text-dark h4 fw-bold mb-1">Agregar Nuevo Producto</h3>
        <p class="text-muted small mb-0">Introduce los datos requeridos para registrar el artículo en el inventario.</p>
    </div>

    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf

        <div class="row">
            <div class="col-md-8 mb-4">
                <label for="nombre" class="form-label text-secondary fw-semibold small">Nombre del Producto <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                    id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Pantalla LED" required>
                <div class="invalid-feedback">Por favor, escribe el nombre del producto.</div>
                @error('nombre') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-4">
                <label for="sku" class="form-label text-secondary fw-semibold small">SKU / Código</label>
                <input type="text" class="form-control @error('sku') is-invalid @enderror"
                    id="sku" name="sku" value="{{ old('sku') }}" placeholder="Ej. PAN-LED-4K">
                @error('sku') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="descripcion" class="form-label text-secondary fw-semibold small">Descripción corta</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                id="descripcion" name="descripcion" rows="2" placeholder="Detalles o especificaciones del producto...">{{ old('descripcion') }}</textarea>
            @error('descripcion') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label for="precio" class="form-label text-secondary fw-semibold small">Precio ($) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror"
                    id="precio" name="precio" value="{{ old('precio') }}" placeholder="0.00" required min="0">
                <div class="invalid-feedback">Ingresa un precio válido mayor o igual a 0.</div>
                @error('precio') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-4">
                <label for="stock" class="form-label text-secondary fw-semibold small">Cantidad en Stock <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('stock') is-invalid @enderror"
                    id="stock" name="stock" value="{{ old('stock', 1) }}" placeholder="Mínimo 0" required min="0">
                <div class="invalid-feedback">La cantidad debe ser un número entero mayor o igual a 0.</div>
                @error('stock') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="categoria_id" class="form-label text-secondary fw-semibold small">Categoría del Producto <span class="text-danger">*</span></label>
            <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
                <option value="" disabled selected>Selecciona una categoría...</option>
                @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
                @endforeach
            </select>
            <div class="invalid-feedback">Por favor, elige una categoría válida.</div>
            @error('categoria_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="imagen" class="form-label text-secondary fw-semibold small">Imagen del Producto</label>
            <input type="file" class="form-control @error('imagen') is-invalid @enderror" id="imagen" name="imagen" accept="image/*">
            @error('imagen') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <input type="hidden" name="activo" value="1">

        <div class="d-flex justify-content-end align-items-center gap-2 border-top pt-4 mt-4">
            <a href="{{ route('productos.index') }}" class="btn btn-light px-4 text-secondary fw-medium">Cancelar</a>
            <button type="submit" class="btn btn-success px-4 fw-medium">Guardar Producto</button>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    });
</script>
@endsection
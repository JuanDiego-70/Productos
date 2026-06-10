@extends('layouts.app.app')

@section('title', 'Editar Producto')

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
        <h3 class="text-dark h4 fw-bold mb-1">Editar Producto: {{ $producto->nombre }}</h3>
        <p class="text-muted small mb-0">Modifica los campos necesarios para actualizar el artículo en el inventario.</p>
    </div>

    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8 mb-4">
                <label for="nombre" class="form-label text-secondary fw-semibold small">Nombre del Producto <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                    id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" placeholder="Ej. Pantalla LED" required>
                <div class="invalid-feedback">Por favor, escribe el nombre del producto.</div>
                @error('nombre') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-4">
                <label for="sku" class="form-label text-secondary fw-semibold small">SKU / Código</label>
                <input type="text" class="form-control @error('sku') is-invalid @enderror"
                    id="sku" name="sku" value="{{ old('sku', $producto->sku) }}" placeholder="Ej. PAN-LED-4K">
                @error('sku') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="descripcion" class="form-label text-secondary fw-semibold small">Descripción corta</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                id="descripcion" name="descripcion" rows="2" placeholder="Detalles del producto...">{{ old('descripcion', $producto->descripcion) }}</textarea>
            @error('descripcion') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label for="precio" class="form-label text-secondary fw-semibold small">Precio ($) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror"
                    id="precio" name="precio" value="{{ old('precio', $producto->precio) }}" placeholder="0.00" required min="0">
                <div class="invalid-feedback">Ingresa un precio válido mayor o igual a 0.</div>
                @error('precio') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-4">
                <label for="stock" class="form-label text-secondary fw-semibold small">Cantidad en Stock <span class="text-danger">*</span></label>
                <input type="number" class="form-control @error('stock') is-invalid @enderror"
                    id="stock" name="stock" value="{{ old('stock', $producto->stock) }}" placeholder="Mínimo 0" required min="0">
                <div class="invalid-feedback">La cantidad debe ser un número entero mayor o igual a 0.</div>
                @error('stock') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="categoria_id" class="form-label text-secondary fw-semibold small">Categoría del Producto <span class="text-danger">*</span></label>
            <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
                <option value="" disabled>Selecciona una categoría...</option>
                @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
                @endforeach
            </select>
            <div class="invalid-feedback">Por favor, elige una categoría válida.</div>
            @error('categoria_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4 p-3 bg-light rounded border">
            <label class="form-label text-secondary fw-semibold d-block small mb-2">Imagen del Producto</label>
            <div class="row align-items-center g-3">
                <div class="col-sm-3 text-center">
                    @if($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                        alt="Imagen actual"
                        class="img-thumbnail rounded shadow-sm"
                        style="max-height: 80px; object-fit: cover; max-width: 100px;">
                    <div class="text-muted mt-1 fw-medium" style="font-size: 0.7rem;">Actual</div>
                    @else
                    <div class="bg-white border rounded d-flex flex-column align-items-center justify-content-center text-muted shadow-sm mx-auto" style="height: 75px; width: 75px;">
                        <i class="bi bi-box-seam text-secondary opacity-50 fs-3"></i>
                    </div>
                    <div class="text-muted mt-1 fw-medium" style="font-size: 0.7rem;">Sin foto</div>
                    @endif
                </div>

                <div class="col-sm-9">
                    <input type="file" class="form-control @error('imagen') is-invalid @enderror" id="imagen" name="imagen" accept="image/*">
                    <div class="form-text text-muted small mt-1" style="font-size: 0.75rem;">
                        Selecciona un archivo solo si deseas reemplazar la imagen actual (JPG, PNG, JPEG).
                    </div>
                    @error('imagen') <div class="text-danger small d-block mt-1">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary fw-semibold small d-block mb-2">Estado del Producto</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="activo" id="estado_activo" value="1" {{ old('activo', $producto->activo) == 1 ? 'checked' : '' }}>
                <label class="form-check-label text-success fw-medium small" for="estado_activo">Activo (Visible)</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="activo" id="estado_inactivo" value="0" {{ old('activo', $producto->activo) == 0 ? 'checked' : '' }}>
                <label class="form-check-label text-danger fw-medium small" for="estado_inactivo">Inactivo</label>
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center gap-2 border-top pt-4 mt-4">
            <a href="{{ route('productos.index') }}" class="btn btn-light px-4 text-secondary fw-medium">Cancelar</a>
            <button type="submit" class="btn btn-warning px-4 fw-medium text-dark shadow-sm">
                Actualizar Producto
            </button>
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
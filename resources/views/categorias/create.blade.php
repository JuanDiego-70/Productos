@extends('layouts.app.app')

@section('title', 'Crear Nueva Categoría')

@section('content')
<style>
    :root {
        --container-width: 750px;
    }
</style>

<div class="py-2">
    <div class="mb-4">
        <a href="{{ route('categorias.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1 opacity-75">
            <i class="bi bi-arrow-left"></i> Volver al Listado de Categorías
        </a>
    </div>

    <div class="mb-4">
        <h3 class="text-dark h4 fw-bold mb-1">Crear Nueva Categoría</h3>
        <p class="text-muted small mb-0">Introduce los datos para registrar una nueva clasificación de productos.</p>
    </div>

    <form action="{{ route('categorias.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="nombre" class="form-label fw-semibold text-secondary small">Nombre de la Categoría <span class="text-danger">*</span></label>
            <input type="text"
                class="form-control form-control-lg fs-6 @error('nombre') is-invalid @enderror"
                id="nombre"
                name="nombre"
                value="{{ old('nombre') }}"
                placeholder="Ej. Electrónica, Ropa, Hogar..."
                required>

            @error('nombre')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="descripcion" class="form-label fw-semibold text-secondary small">Descripción</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                id="descripcion"
                name="descripcion"
                rows="3"
                placeholder="Escribe una breve descripción...">{{ old('descripcion') }}</textarea>

            @error('descripcion')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="imagen" class="form-label fw-semibold text-secondary small">Imagen de la Categoría</label>
            <input type="file"
                class="form-control @error('imagen') is-invalid @enderror"
                id="imagen"
                name="imagen"
                accept="image/*">
            <div class="form-text text-muted small">Formatos permitidos: JPG, PNG, JPEG.</div>

            @error('imagen')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold text-secondary small d-block">Estado Inicial</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="activo" id="estado_activo" value="1" checked>
                <label class="form-check-label text-success fw-medium small" for="estado_activo">
                    Activo (Visible en el sistema)
                </label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="activo" id="estado_inactivo" value="0">
                <label class="form-check-label text-danger fw-medium small" for="estado_inactivo">
                    Inactivo
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center gap-2 border-top pt-4 mt-4">
            <a href="{{ route('categorias.index') }}" class="btn btn-light px-4 text-secondary fw-medium">Cancelar</a>
            <button type="submit" class="btn btn-success px-4 fw-medium">
                Guardar Categoría
            </button>
        </div>

    </form>
</div>
@endsection
@extends('layouts.app.app')

@section('title', 'Editar Categoría')

@section('content')
<style>
    :root {
        --container-width: 700px;
    }
</style>

<div class="py-2">
    <div class="mb-4">
        <a href="{{ route('categorias.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1 opacity-75 hover-opacity-100">
            <i class="bi bi-arrow-left"></i> Volver al Listado de Categorías
        </a>
    </div>

    <div class="mb-4">
        <h3 class="text-dark h4 fw-bold mb-1">Editar Categoría: {{ $categoria->nombre }}</h3>
        <p class="text-muted small mb-0">Modifica los campos necesarios para actualizar el registro en el sistema.</p>
    </div>

    <form action="{{ route('categorias.update', $categoria->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nombre" class="form-label fw-semibold text-secondary small">Nombre de la Categoría <span class="text-danger">*</span></label>
            <input type="text"
                class="form-control @error('nombre') is-invalid @enderror"
                id="nombre"
                name="nombre"
                value="{{ old('nombre', $categoria->nombre) }}"
                placeholder="Ej. Electrónica, Ropa..."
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
                placeholder="Escribe una breve descripción...">{{ old('descripcion', $categoria->descripcion) }}</textarea>

            @error('descripcion')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="mb-4 p-3 bg-light rounded border">
            <label class="form-label fw-semibold text-secondary d-block small mb-2">Imagen de la Categoría</label>

            <div class="row align-items-center g-3">
                <div class="col-sm-3 text-center">
                    @if($categoria->imagen)
                    <img src="{{ asset('storage/' . $categoria->imagen) }}"
                        alt="Imagen actual"
                        class="img-thumbnail rounded shadow-sm"
                        style="max-height: 80px; object-fit: cover; max-width: 100px;">
                    <div class="text-muted mt-1 fw-medium" style="font-size: 0.7rem;">Actual</div>
                    @else
                    <div class="bg-white border rounded d-flex flex-column align-items-center justify-content-center text-muted shadow-sm mx-auto" style="height: 75px; width: 75px;">
                        <i class="bi bi-folder2 text-secondary opacity-50 fs-3"></i>
                    </div>
                    <div class="text-muted mt-1 fw-medium" style="font-size: 0.7rem;">Sin foto</div>
                    @endif
                </div>

                <div class="col-sm-9">
                    <input type="file"
                        class="form-control @error('imagen') is-invalid @enderror"
                        id="imagen"
                        name="imagen"
                        accept="image/*">
                    <div class="form-text text-muted small mt-1" style="font-size: 0.75rem;">
                        Selecciona un archivo solo si deseas reemplazar la imagen actual (JPG, PNG, JPEG. Máx 2MB).
                    </div>

                    @error('imagen')
                    <div class="invalid-feedback d-block mt-1">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold text-secondary small d-block mb-2">Estado de la Categoría</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="activo" id="estado_activo" value="1" {{ old('activo', $categoria->activo) == 1 ? 'checked' : '' }}>
                <label class="form-check-label text-success fw-medium small" for="estado_activo">
                    Activo (Visible)
                </label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="activo" id="estado_inactivo" value="0" {{ old('activo', $categoria->activo) == 0 ? 'checked' : '' }}>
                <label class="form-check-label text-danger fw-medium small" for="estado_inactivo">
                    Inactivo
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center gap-2 border-top pt-4 mt-4">
            <a href="{{ route('categorias.index') }}" class="btn btn-light px-4 text-secondary fw-medium">Cancelar</a>
            <button type="submit" class="btn btn-warning px-4 fw-medium text-dark shadow-sm">
                Actualizar Categoría
            </button>
        </div>

    </form>
</div>
@endsection
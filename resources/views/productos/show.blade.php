@extends('layouts.app.app')

@section('title', 'Detalle del Producto')

@section('content')
<style>
    :root {
        --container-width: 850px;
    }
</style>

<div class="py-2">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('productos.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1 opacity-75 hover-opacity-100">
            <i class="bi bi-arrow-left"></i> Volver al Listado de Productos
        </a>

        <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-outline-warning px-3 d-inline-flex align-items-center gap-1 fw-medium">
            <i class="bi bi-pencil-square"></i> Editar Producto
        </a>
    </div>

    <div class="row align-items-start mb-4">
        <div class="col-md-5 text-center mb-4 mb-md-0">
            @if($producto->imagen)
            <img src="{{ asset('storage/' . $producto->imagen) }}"
                alt="Imagen de {{ $producto->nombre }}"
                class="img-fluid rounded shadow-sm border"
                style="max-height: 280px; object-fit: cover; width: 100%;">
            @else
            <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center border py-5" style="min-height: 250px; color: #adb5bd;">
                <i class="bi bi-box-seam fs-1 text-secondary opacity-50"></i>
                <span class="small mt-2 fw-medium text-secondary">Sin imagen para este artículo</span>
            </div>
            @endif
        </div>

        <div class="col-md-7">

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge bg-primary-subtle text-primary px-2.5 py-1.5 fw-semibold small d-inline-flex align-items-center gap-1">
                    <i class="bi bi-folder2"></i> Categoría: {{ $producto->categoria->nombre ?? 'Sin Categoría' }}
                </span>

                @if($producto->activo == 1)
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1.5 fw-semibold">Activo</span>
                @else
                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1.5 fw-semibold">Inactivo</span>
                @endif
            </div>

            <h2 class="text-dark fw-bold mb-1 h3">{{ $producto->nombre }}</h2>

            <p class="text-muted small mb-4">
                <strong>SKU / Código:</strong> <code class="text-dark bg-light px-2 py-1 rounded border">{{ $producto->sku ?? 'No asignado' }}</code>
            </p>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="p-3 bg-light rounded border-bottom border-3 border-primary-subtle text-center shadow-sm">
                        <span class="text-muted small d-block text-uppercase fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Precio Unitario</span>
                        <span class="fs-4 fw-bold text-success">${{ number_format($producto->precio, 2) }}</span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-light rounded border-bottom border-3 border-secondary-subtle text-center shadow-sm">
                        <span class="text-muted small d-block text-uppercase fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Disponibilidad</span>
                        <span class="fs-4 fw-bold {{ $producto->stock > 5 ? 'text-dark' : 'text-danger' }}">
                            {{ $producto->stock }} <small class="fs-6 text-muted fw-normal">uds.</small>
                        </span>
                    </div>
                </div>
            </div>

            <label class="form-label text-secondary fw-semibold mb-1 small">Descripción del Artículo:</label>
            <div class="text-muted p-3 bg-light rounded border-start border-3 border-primary-subtle fs-6" style="white-space: pre-line; min-height: 80px;">
                {{ $producto->descripcion ?? 'Este producto no cuenta con especificaciones o descripción detallada por el momento.' }}
            </div>

        </div>
    </div>

    <div class="row mt-5 pt-3 border-top text-center text-md-start g-2">
        <div class="col-md-6 text-muted small">
            <span class="fw-medium text-secondary">Fecha de Alta:</span> {{ $producto->created_at ? $producto->created_at->format('d/m/Y h:i A') : 'N/A' }}
        </div>
        <div class="col-md-6 text-md-end text-muted small">
            <span class="fw-medium text-secondary">Última Modificación:</span> {{ $producto->updated_at ? $producto->updated_at->format('d/m/Y h:i A') : 'N/A' }}
        </div>
    </div>

</div>
@endsection
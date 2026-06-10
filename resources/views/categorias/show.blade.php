@extends('layouts.app.app')

@section('title', 'Detalle de la Categoría')

@section('content')
<style>
    :root {
        --container-width: 900px;
    }
</style>

<div class="py-2">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('categorias.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1 opacity-75 hover-opacity-100">
            <i class="bi bi-arrow-left"></i> Volver al Listado de Categorías
        </a>

        <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-sm btn-outline-warning px-3 d-inline-flex align-items-center gap-1 fw-medium">
            <i class="bi bi-pencil-square"></i> Editar Datos
        </a>
    </div>

    <div class="row align-items-center mb-5">
        <div class="col-md-4 text-center mb-4 mb-md-0">
            @if($categoria->imagen)
            <img src="{{ asset('storage/' . $categoria->imagen) }}"
                alt="Imagen de {{ $categoria->nombre }}"
                class="img-fluid rounded shadow-sm border"
                style="max-height: 200px; object-fit: cover; width: 100%;">
            @else
            <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center border py-5" style="color: #adb5bd;">
                <i class="bi bi-folder2 fs-1 text-secondary opacity-50"></i>
                <span class="small mt-2 fw-medium text-secondary">Sin imagen asignada</span>
            </div>
            @endif
        </div>

        <div class="col-md-8">
            <div class="d-flex align-items-center gap-2 mb-2">
                @if($categoria->activo)
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1.5 fw-semibold">Activo</span>
                @else
                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1.5 fw-semibold">Inactivo</span>
                @endif
            </div>

            <h2 class="text-dark fw-bold mb-3 h3">{{ $categoria->nombre }}</h2>

            <p class="text-secondary fw-semibold mb-1 small">Descripción:</p>
            <div class="text-muted bg-light p-3 rounded border-start border-3 border-primary-subtle fs-6" style="white-space: pre-line; min-height: 80px;">
                {{ $categoria->descripcion ?? 'Esta categoría no cuenta con una descripción detallada todavía.' }}
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="border-bottom pb-2 mb-3">
            <h4 class="text-dark h6 fw-bold m-0 d-flex align-items-center gap-2">
                <i class="bi bi-boxes text-primary"></i> Productos vinculados a esta categoría
            </h4>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 border-top">
                <thead class="table-light text-secondary small text-uppercase">
                    <tr>
                        <th class="px-3 py-3" style="width: 50%;">Producto</th>
                        <th class="py-3">Precio</th>
                        <th class="text-center py-3">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categoria->productos as $producto)
                    <tr>
                        <td class="px-3 fw-semibold text-dark">
                            <a href="{{ route('productos.show', $producto->id) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $producto->nombre }}
                            </a>
                        </td>
                        <td class="text-secondary fw-medium">${{ number_format($producto->precio, 2) }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-2.5 py-1.5">{{ $producto->stock }} u.</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted small">
                            <i class="bi bi-info-circle d-block fs-3 mb-2 opacity-50"></i>
                            No hay productos asignados a esta categoría actualmente.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row mt-5 pt-3 border-top text-center text-md-start g-2">
        <div class="col-md-6 text-muted small">
            <span class="fw-medium text-secondary">Fecha de Registro:</span> {{ $categoria->created_at ? $categoria->created_at->format('d/m/Y h:i A') : 'N/A' }}
        </div>
        <div class="col-md-6 text-md-end text-muted small">
            <span class="fw-medium text-secondary">Última Actualización:</span> {{ $categoria->updated_at ? $categoria->updated_at->format('d/m/Y h:i A') : 'N/A' }}
        </div>
    </div>

</div>
@endsection
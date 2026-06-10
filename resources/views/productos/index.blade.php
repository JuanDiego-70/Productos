@extends('layouts.app.app')

@section('title', 'Listado de Productos')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
    <strong>¡Acción completada con éxito!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
    <strong>¡Hubo un problema!</strong> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h3 class="m-0 text-secondary h4 fw-bold">Lista de Productos</h3>

        <div class="flex-grow-1 mx-4" style="max-width: 350px;">
            <input type="text" id="buscadorProductos" class="form-control" placeholder="Buscar producto por nombre o categoría...">
        </div>

        <a href="{{ route('productos.create') }}" class="btn btn-success px-4 fw-medium">
            + Nuevo Producto
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaProductos">
                <thead class="table-light text-center text-secondary text-uppercase fs-7">
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre del Producto</th>
                        <th>SKU / Código</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                    <tr class="text-center fila-producto">
                        <td>
                            @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="rounded shadow-sm border" style="width: 45px; height: 45px; object-fit: cover;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center border mx-auto" style="width: 45px; height: 45px; color: #adb5bd; font-size: 1.2rem;">📁</div>
                            @endif
                        </td>

                        <td class="fw-bold text-dark text-start px-3 nombre-producto">{{ $producto->nombre }}</td>
                        <td class="text-muted small">{{ $producto->sku ?? 'N/A' }}</td>
                        <td class="text-secondary fw-semibold">${{ number_format($producto->precio, 2) }}</td>
                        <td>
                            <span class="badge {{ $producto->stock > 5 ? 'bg-light text-dark border' : 'bg-danger-subtle text-danger' }} px-2">
                                {{ $producto->stock }} u.
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-secondary-subtle text-secondary font-weight-medium categoria-producto">
                                {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                            </span>
                        </td>

                        <td>
                            @if($producto->activo == 1)
                            <span class="badge rounded-pill bg-success-subtle text-success px-3">Activo</span>
                            @else
                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Inactivo</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>

                                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este producto? En base de datos quedará registrado de forma inactiva.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach

                    @if($productos->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            No hay productos registrados en la base de datos.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('buscadorProductos').addEventListener('input', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('.fila-producto');

            filas.forEach(function(fila) {
                let nombre = fila.querySelector('.nombre-producto').textContent.toLowerCase();
                let categoria = fila.querySelector('.categoria-producto').textContent.toLowerCase();

                if (nombre.includes(filtro) || categoria.includes(filtro)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
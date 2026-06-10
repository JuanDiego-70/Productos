@extends('layouts.app.app')

@section('title', 'Listado de Categorías')

@section('content')
<div class="container mt-4">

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
            <h3 class="m-0 text-secondary h4 fw-bold">Listado de Categorías</h3>

            <a href="{{ route('categorias.create') }}" class="btn btn-success px-4 fw-medium">
                + Nueva Categoría
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center text-secondary text-uppercase fs-7">
                        <tr>
                            <th>Nombre de la Categoría</th>
                            <th>Descripción</th>
                            <th>Imagen</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categorias as $categoria)
                        <tr class="text-center">
                            <td class="fw-bold text-dark text-start px-4">{{ $categoria->nombre }}</td>
                            <td class="text-muted text-start">{{ $categoria->descripcion ?? 'Sin descripción' }}</td>
                            <td>
                                @if($categoria->imagen)
                                <img src="{{ asset('storage/' . $categoria->imagen) }}" alt="{{ $categoria->nombre }}" class="rounded shadow-sm border" style="width: 45px; height: 45px; object-fit: cover;">
                                @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center border mx-auto" style="width: 45px; height: 45px; color: #adb5bd;">📁</div>
                                @endif
                            </td>
                            <td>
                                @if($categoria->activo)
                                <span class="badge rounded-pill bg-success-subtle text-success px-3">Activo</span>
                                @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('categorias.show', $categoria->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                    <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>

                                    <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría? Esta acción no se puede deshacer.')">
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

                        @if($categorias->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No hay categorías registradas en la base de datos.
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
<form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría? Esta acción borrará permanentemente el registro y su imagen del sistema.')">
    @csrf
    @method('DELETE') <button type="submit" class="btn btn-sm btn-outline-danger">
        Eliminar
    </button>
</form>
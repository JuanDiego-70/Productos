<?php

namespace App\Http\Controllers\producto;

use App\Http\Controllers\Controller;
use App\Models\Categorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- OBLIGATORIO: Agrega esto para manejar los archivos

class CategoriasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias = Categorias::where('activo', '!=', 2)->get();

        return view('categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('categorias', 'public');
        }

        Categorias::create($data);

        return redirect()->route('categorias.index')->with('success', 'Categoría creada con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categoria = Categorias::findOrFail($id);
        return view('categorias.show', compact('categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categoria = Categorias::findOrFail($id);
        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categoria = Categorias::findOrFail($id);

        // 1. Modificamos la validación de 'imagen' y ajustamos 'activo' para aceptar 0 o 1
        $request->validate([
            'nombre' => 'required|string|max:50|unique:categorias,nombre,' . $id,
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'activo' => 'required|in:0,1', // <-- Cambiado de 'boolean' a 'in:0,1' para convivir con el estado 2
        ]);

        $data = $request->all();

        // 2. Si el usuario sube una NUEVA foto al editar
        if ($request->hasFile('imagen')) {
            // OPCIONAL: Borra la foto vieja del servidor para no acumular basura
            if ($categoria->imagen) {
                Storage::disk('public')->delete($categoria->imagen);
            }

            // Guarda la nueva foto
            $data['imagen'] = $request->file('imagen')->store('categorias', 'public');
        }

        // 3. Se actualiza con el método original
        $categoria->update($data);

        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada con éxito.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categoria = Categorias::findOrFail($id);

        try {
            // Al "eliminar", la marcamos con el estado 2 para que el index la ignore
            $categoria->update([
                'activo' => 2
            ]);

            return redirect()->route('categorias.index')->with('success', 'Categoría eliminada de la vista con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('categorias.index')->with('error', 'Ocurrió un problema al intentar eliminar la categoría.');
        }
    }
}

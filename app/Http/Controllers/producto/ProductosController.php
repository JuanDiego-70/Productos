<?php

namespace App\Http\Controllers\producto;

use App\Http\Controllers\Controller;
use App\Models\Categorias;
use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- OBLIGATORIO: Para gestionar las fotos de productos

class ProductosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Traemos solo los productos que no estén eliminados (activo != 2)
        $productos = Productos::with('categoria')->where('activo', '!=', 2)->get();
        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Cambiado a 1 para que coincida con el nuevo sistema de estados
        $categorias = Categorias::where('activo', 1)->get();
        return view('productos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Modificamos la validación de 'imagen' para aceptar archivos reales
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|max:20|unique:productos,sku',
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validación de imagen física
        ]);

        $data = $request->all();

        // Por defecto, al crear el producto, le forzamos el estado activo en 1
        $data['activo'] = 1;

        // 2. Procesamos y guardamos la foto si el usuario subió una
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        // 3. Se mantiene la creación masiva original de tu asesor
        Productos::create($data);

        return redirect()->route('productos.index')->with('success', 'Producto creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $producto = Productos::with('categoria')->findOrFail($id);
        return view('productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $producto = Productos::findOrFail($id);
        // Cambiado a 1 para listar solo las categorías realmente activas al editar
        $categorias = Categorias::where('activo', 1)->get();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $producto = Productos::findOrFail($id);

        // 1. Modificamos la validación de 'imagen' y ajustamos 'activo' para restringir a 0 o 1
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|max:20|unique:productos,sku,' . $id,
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'activo' => 'required|in:0,1', // <-- Cambiado para convivir con el estado 2 (eliminado)
        ]);

        $data = $request->all();

        // 2. Si se sube una nueva foto, limpiamos la anterior y guardamos la nueva
        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        // 3. Se mantiene la actualización masiva original
        $producto->update($data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $producto = Productos::findOrFail($id);

        try {
            // Aplicamos la misma eliminación lógica limpia: cambiamos su estado a 2 para ocultarlo
            $producto->update([
                'activo' => 2
            ]);

            return redirect()->route('productos.index')->with('success', 'Producto eliminado con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('productos.index')->with('error', 'Ocurrió un problema al intentar eliminar el producto.');
        }
    }
}

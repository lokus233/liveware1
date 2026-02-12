<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Proveedore;
use App\Models\Tienda;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;


class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('productos.index',[
            'productos' => Producto::with(['tienda', 'proveedor'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('producto-create');
       $tiendas = Tienda::all();
       $proveedores = Proveedore::all();
    return view('productos.create', compact('tiendas', 'proveedores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'precio' => 'required|numeric|min:0',
        'tienda_id' => 'required|exists:tiendas,id',
        'proveedore_id' => 'required|exists:proveedores,id',
        'imagen' => 'nullable|image',
    ]);
        $datos['proveedore_id'] = 1;
        $file = $request->file('imagen');
        $imagen_jpg = Image::read($file)->scale(null, 400)
                                               ->toJpeg(80);
        $producto = Producto::create(attributes: $datos);

        if($request->hasFile(key:'imagen')){
            $nombre = $producto->id . '.jpg';
            Storage::disk('public')->put(imagen_path_relativa($nombre), $imagen_jpg);
            $producto->imagen = $nombre;
            $producto->save();
            }

    return redirect()->route('productos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        $producto->load(['tienda', 'proveedor']);

    return view('productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
    }
}

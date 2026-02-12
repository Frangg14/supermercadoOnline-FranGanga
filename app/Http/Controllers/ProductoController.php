<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Producto::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductoRequest $request)
    {
        $producto = new Producto();
        $producto->id_categoria  = $request->id_categoria;
        $producto->nombre  = $request->nombre;
        $producto->precio  = $request->precio;
        $producto->descripcion  = $request->descripcion;
        $producto->stock  = $request->stock;
        $producto->unidad_medida  = $request->unidad_medida;
        $producto->marca  = $request->marca;
        $producto->origen  = $request->origen;
        $producto->disponible  = $request->disponible;

        $producto->save();

        return response([
            "error"=>false,
            "message"=>"Producto registrado correctamente",
            "data"=>$producto,
            "code"=>201
        ],201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return $producto;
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
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->id_categoria  = $request->id_categoria??$producto->id_categoria;
        $producto->nombre  = $request->nombre??$producto->nombre;
        $producto->precio  = $request->precio??$producto->precio;
        $producto->descripcion = $request->descripcion??$producto->descripcion;
        $producto->stock  = $request->stock??$producto->stock;
        $producto->unidad_medida  = $request->unidad_medida??$producto->unidad_medida;
        $producto->marca  = $request->marca??$producto->marca;
        $producto->origen  = $request->origen??$producto->origen;
        $producto->disponible  = $request->disponible??$producto->disponible;

        $producto->save();

        return response([
            "error"=>false,
            "message"=>"Producto " . $producto->id . " actualizado correctamente",
            "data"=>$producto,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        if(!$producto->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar el producto",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Producto eliminado",
                "code" => 200
            ],200);
        }
    }
}

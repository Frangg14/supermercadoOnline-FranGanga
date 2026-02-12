<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarritoRequest;
use App\Http\Requests\UpdateCarritoRequest;
use App\Models\Carrito;

class CarritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Carrito::all();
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
    public function store(StoreCarritoRequest $request)
    {
        $carrito = new Carrito();
        $carrito->activo = $request->activo;
        $carrito->id_user  = $request->id_user;

        $carrito->save();

        return response([
            "error"=>false,
            "message"=>"Carrito registrado correctamente",
            "data"=>$carrito,
            "code"=>201
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrito $carrito)
    {
        return $carrito;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrito $carrito)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarritoRequest $request, Carrito $carrito)
    {
        $carrito->activo = $request->activo??$carrito->activo;
        $carrito->id_user  = $request->id_user??$carrito->id_user;

        $carrito->save();

        return response([
            "error"=>false,
            "message"=>"Carrito actualizado correctamente",
            "data"=>$carrito,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carrito $carrito)
    {
        if(!$carrito->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar el carrito",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Carrito eliminado",
                "code" => 200
            ],200);
        }
    }
}

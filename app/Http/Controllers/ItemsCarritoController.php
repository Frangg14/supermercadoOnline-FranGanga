<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemsCarritoRequest;
use App\Http\Requests\UpdateItemsCarritoRequest;
use App\Models\ItemsCarrito;

class ItemsCarritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ItemsCarrito::all();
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
    public function store(StoreItemsCarritoRequest $request)
    {
        $itemsCarrito = new ItemsCarrito();
        $itemsCarrito->id_carrito = $request->id_carrito;
        $itemsCarrito->id_producto  = $request->id_producto;
        $itemsCarrito->cantidad = $request->cantidad;

        $itemsCarrito->save();

        return response([
            "error"=>false,
            "message"=>"Item del carrito " . $itemsCarrito->id_carrito . " registrado correctamente",
            "data"=>$itemsCarrito,
            "code"=>201
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ItemsCarrito $itemsCarrito)
    {
        return $itemsCarrito;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ItemsCarrito $itemsCarrito)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemsCarritoRequest $request, ItemsCarrito $itemsCarrito)
    {
        $itemsCarrito->id_carrito = $request->id_carrito??$itemsCarrito->id_carrito;
        $itemsCarrito->id_producto  = $request->id_producto??$itemsCarrito->id_producto;
        $itemsCarrito->cantidad = $request->cantidad??$itemsCarrito->cantidad;

        $itemsCarrito->save();

        return response([
            "error"=>false,
            "message"=>"El item " . $itemsCarrito->id . " del carrito " . $itemsCarrito->id_carrito . " actualizado correctamente",
            "data"=>$itemsCarrito,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ItemsCarrito $itemsCarrito)
    {
        if(!$itemsCarrito->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar el item del carrito",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Item del carrito eliminado",
                "code" => 200
            ],200);
        }
    }
}

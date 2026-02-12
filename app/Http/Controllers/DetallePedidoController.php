<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetallePedidoRequest;
use App\Http\Requests\UpdateDetallePedidoRequest;
use App\Models\DetallePedido;

class DetallePedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return DetallePedido::all();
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
    public function store(StoreDetallePedidoRequest $request)
    {
        $detallePedido = new DetallePedido();
        $detallePedido->id_pedido  = $request->id_pedido;
        $detallePedido->id_producto  = $request->id_producto;
        $detallePedido->cantidad  = $request->cantidad;
        $detallePedido->precio_unitario = $request->precio_unitario;
        $detallePedido->subtotal = $request->subtotal;

        $detallePedido->save();

        return response([
            "error"=>false,
            "message"=>"Detalle del pedido " . $detallePedido->id_pedido . " registrado correctamente",
            "data"=>$detallePedido,
            "code"=>201
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(DetallePedido $detallePedido)
    {
        return $detallePedido;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DetallePedido $detallePedido)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDetallePedidoRequest $request, DetallePedido $detallePedido)
    {
        $detallePedido->id_pedido  = $request->id_pedido??$detallePedido->id_pedido;
        $detallePedido->id_producto  = $request->id_producto??$detallePedido->id_producto;
        $detallePedido->cantidad  = $request->cantidad??$detallePedido->cantidad;
        $detallePedido->precio_unitario = $request->precio_unitario??$detallePedido->precio_unitario;
        $detallePedido->subtotal = $request->subtotal??$detallePedido->subtotal;

        $detallePedido->save();

        return response([
            "error"=>false,
            "message"=>"Detalle del pedido " . $detallePedido->id_pedido . " actualizado correctamente",
            "data"=>$detallePedido,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetallePedido $detallePedido)
    {
        if(!$detallePedido->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar el detalle del pedido",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Detalle del pedido eliminado",
                "code" => 200
            ],200);
        }
    }
}

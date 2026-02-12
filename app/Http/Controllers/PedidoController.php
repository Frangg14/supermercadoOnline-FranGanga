<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Models\Pedido;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Pedido::all();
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
    public function store(StorePedidoRequest $request)
    {
        $pedido = new Pedido();
        $pedido->fecha_pedido=$request->fecha_pedido;
        $pedido->subtotal=$request->subtotal;
        $pedido->costo_envio=$request->costo_envio;
        $pedido->costo_total=$request->costo_total;
        $pedido->estado=$request->estado;
        $pedido->metodo_pago=$request->metodo_pago;
        $pedido->fecha_entrega_estimada=$request->fecha_entrega_estimada;
        $pedido->fecha_entrega_real=$request->fecha_entrega_real;
        $pedido->id_user=$request->id_user;
        $pedido->id_direccion=$request->id_direccion;

        $pedido->save();

        return response([
            "error"=>false,
            "message"=>"Pedido registrado correctamente",
            "data"=>$pedido,
            "code"=>201
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        return $pedido;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pedido $pedido)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePedidoRequest $request, Pedido $pedido)
    {
        $pedido->fecha_pedido=$request->fecha_pedido??$pedido->fecha_pedido;
        $pedido->subtotal=$request->subtotal??$pedido->subtotal;
        $pedido->costo_envio=$request->costo_envio??$pedido->costo_envio;
        $pedido->costo_total=$request->costo_total??$pedido->costo_total;
        $pedido->estado=$request->estado??$pedido->estado;
        $pedido->metodo_pago=$request->metodo_pago??$pedido->metodo_pago;
        $pedido->fecha_entrega_estimada=$request->fecha_entrega_estimada??$pedido->fecha_entrega_estimada;
        $pedido->fecha_entrega_real=$request->fecha_entrega_real??$pedido->fecha_entrega_real;
        $pedido->id_user=$request->id_user??$pedido->id_user;
        $pedido->id_direccion=$request->id_direccion??$pedido->id_direccion;

        $pedido->save();

        return response([
            "error"=>false,
            "message"=>"Pedido " . $pedido->id . " actualizado correctamente",
            "data"=>$pedido,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pedido $pedido)
    {
        if(!$pedido->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar el pedido",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Pedido eliminado",
                "code" => 200
            ],200);
        }
    }
}

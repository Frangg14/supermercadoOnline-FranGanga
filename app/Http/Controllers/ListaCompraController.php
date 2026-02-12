<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListaCompraRequest;
use App\Http\Requests\UpdateListaCompraRequest;
use App\Models\ListaCompra;

class ListaCompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ListaCompra::all();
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
    public function store(StoreListaCompraRequest $request)
    {
        $listaCompra = new ListaCompra();
        $listaCompra->nombre_lista = $request->nombre_lista;
        $listaCompra->descripcion = $request->descripcion;
        $listaCompra->es_favorita = $request->es_favorita;
        $listaCompra->id_user  = $request->id_user;

        $listaCompra->save();

        return response([
            "error"=>false,
            "message"=>"Lista de compra registrada correctamente",
            "data"=>$listaCompra,
            "code"=>201
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ListaCompra $listaCompra)
    {
        return $listaCompra;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ListaCompra $listaCompra)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateListaCompraRequest $request, ListaCompra $listaCompra)
    {
        $listaCompra->nombre_lista = $request->nombre_lista??$listaCompra->nombre_lista;
        $listaCompra->descripcion = $request->descripcion??$listaCompra->descripcion;
        $listaCompra->es_favorita = $request->es_favorita??$listaCompra->es_favorita;
        $listaCompra->id_user  = $request->id_user??$listaCompra->id_user;

        $listaCompra->save();

        return response([
            "error"=>false,
            "message"=>"Lista de compra " . $listaCompra->id . " actualizada correctamente",
            "data"=>$listaCompra,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ListaCompra $listaCompra)
    {
        if(!$listaCompra->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar la lista de compra",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Lista eliminada correctamente",
                "code" => 200
            ],200);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDireccionRequest;
use App\Http\Requests\UpdateDireccionRequest;
use App\Models\Direccion;

class DireccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Direccion::all();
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
    public function store(StoreDireccionRequest $request)
    {
        $direccion = new Direccion();
        $direccion->calle = $request->calle;
        $direccion->ciudad = $request->ciudad;
        $direccion->provincia = $request->provincia;
        $direccion->cod_postal  = $request->cod_postal;
        $direccion->id_user = $request->id_user;

        $direccion->save();

        return response([
            "error"=>false,
            "message"=>"Dirección registrada correctamente",
            "data"=>$direccion,
            "code"=>201
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Direccion $direccion)
    {
        return $direccion;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Direccion $direccion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDireccionRequest $request, Direccion $direccion)
    {
        $direccion->calle = $request->calle??$direccion->calle;
        $direccion->ciudad = $request->ciudad??$direccion->ciudad;
        $direccion->provincia = $request->provincia??$direccion->provincia;
        $direccion->cod_postal  = $request->cod_postal??$direccion->cod_postal;
        $direccion->id_user = $request->id_user??$direccion->id_user;

        $direccion->save();

        return response([
            "error"=>false,
            "message"=>"Dirección " . $direccion->id . " actualizada correctamente",
            "data"=>$direccion,
            "code"=>201
        ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Direccion $direccion)
    {
        if(!$direccion->delete()){
            return response([
                "error"=>true,
                "message"=>"Error al eliminar la dirección",
                "code"=>500
            ],500);
        } else {
            return response([
                "error"=>false,
                "message"=>"Dirección eliminada correctamente",
                "code"=>200
            ],200);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Categoria::all();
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
    public function store(StoreCategoriaRequest $request)
    {
        //Al haberse creado en el seeder, no es necesario usar este método, pero en el proyecto final si sería necesario
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //En este caso solo me devolvera la peticion de index
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        //Por la misma razón que en store
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        /*Si no tiene un producto asociado a la categoría sí que se podría eliminar,
        de lo contrario da error*/
        if(!$categoria->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar la categoria",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Categoria eliminada",
                "code" => 200
            ],200);
        }
    }
}

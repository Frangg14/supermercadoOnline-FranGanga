<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->all('name','email','password', 'telefono'));
        if(!$user){
            return response([
                "error" => true,
                "message" => "No se pudo crear el usuario",
                "code" => 500
            ],500);
        } else {
            return response([
               "error" => false,
               "message" => "Usuario creado correctamente",
               "data" => $user,
            ],201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return $user;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->all());
        if(!$user){
            return response([
                "error" => true,
                "message" => "No se pudo actualizar el usuario",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Usuario actualizado correctamente",
                "data" => $user,
            ],201);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if(!$user->delete()){
            return response([
                "error" => true,
                "message" => "Error al eliminar al usuario",
                "code" => 500
            ],500);
        } else {
            return response([
                "error" => false,
                "message" => "Usuario eliminado",
                "code" => 200
            ],200);
        }
    }

    public function verify(LoginUserRequest $request) {
        $resultado = Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ]);
        if(!$resultado){
            return response([
                "error" => true,
                "message" => "No se ha podido autenticar el usuario",
            ],401);
        } else {
            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;
            return response([
                "error" => false,
                "message" => "Usuario autenticado",
                "token" => $token,
                "token_type" => "Bearer"
            ],200);
        }
    }
    public function logout(Request $request)
    {
        $user = Auth::user();
        if(!$user->tokens()->delete()){
            return response([
                "error"=>true,
                "message"=>"No se pudo borrar el usuario.",

            ],500);
        } else {
            return response([
                "error"=>false,
                "message"=>"Cierre de sesión correcto.",
            ], 200);
        }
    }
}

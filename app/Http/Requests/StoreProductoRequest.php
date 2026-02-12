<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "nombre"=>"required|string|max:100",
            "precio"=>"required|numeric|min:0.9",
            "descripcion"=>"required|string",
            "stock"=>"required|integer|min:1",
            "unidad_medida"=>"required|string|max:2",
            "marca"=>"required|string|max:100",
            "origen"=>"string|max:100",
            "disponible"=>"required|boolean",
        ];
    }
}

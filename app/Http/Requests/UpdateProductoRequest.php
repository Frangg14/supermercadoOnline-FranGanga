<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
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
            "nombre"=>"string|max:100",
            "precio"=>"numeric|min:0.9",
            "descripcion"=>"string",
            "stock"=>"integer|min:1",
            "unidad_medida"=>"string|max:2",
            "marca"=>"string|max:100",
            "origen"=>"string|max:100",
            "disponible"=>"boolean",
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDireccionRequest extends FormRequest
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
            "calle" => "required|string",
            "ciudad" => "required|string",
            "provincia" => "required|string",
            "cod_postal" => "required|string|max:7"
        ];
    }

    public function messages(): array {
        return [
            "calle.required" => "El campo Calle es obligatorio",
            "ciudad.required" => "El campo Ciudad es obligatorio",
            "provincia.required" => "El campo Provincia es obligatorio",
            "cod_postal.max" => "No puede contener mas de 7 caracteres",
            "cod_postal.required" => "El campo Codigo Postal es obligatorio",
        ];
    }
}

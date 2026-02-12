<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDireccionRequest extends FormRequest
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
            "calle" => "string",
            "ciudad" => "string",
            "provincia" => "string",
            "cod_postal" => "string|max:7"
        ];
    }

    public function messages(): array {
        return [
            "cod_postal.max" => "No puede contener mas de 7 caracteres"
        ];
    }
}

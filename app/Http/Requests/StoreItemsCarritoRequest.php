<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemsCarritoRequest extends FormRequest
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
            "cantidad"=>"required|integer|between:1,100",
        ];
    }

    public function messages(): array {
        return [
            "cantidad.required"=>"La cantidad es requerida.",
            "cantidad.between" => "La cantidad debe ser entre 1 y 100"
        ];
    }
}

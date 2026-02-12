<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePedidoRequest extends FormRequest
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
            "fecha_pedido" => "string",
            "estado" => "string",
            "metodo_pago" => "string",
            "fecha_entrega_estimada" => "string",
            "fecha_entrega_real" => "string"
        ];
    }

    public function messages(): array {
        return [
            "fecha_pedido" => "Hay un problema en el campo Fecha de Pedido",
        ];
    }
}

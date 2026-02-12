<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePedidoRequest extends FormRequest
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
            "subtotal" => "required",
            "costo_envio" => "required",
            "costo_total" => "required",
            "estado" => "string",
            "metodo_pago" => "string",
            "fecha_entrega_estimada" => "string",
            "fecha_entrega_real" => "string"
        ];
    }

    public function messages(): array {
        return [
            "fecha_pedido" => "Hay un problema en el campo Fecha de Pedido",
            "subtotal.required" => "El campo Subtotal es obligatorio",
            "costo_envio.required" => "El campo Cantidad de Envio es obligatorio",
            "costo_total.required" => "El campo Cantidad de Total es obligatorio",
        ];
    }
}

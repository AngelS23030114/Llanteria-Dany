<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cli_nombre' => 'required|string',
            'cli_ap_paterno' => 'required|string',
            'cli_ap_mater' => 'required|string',
            'cli_correo' => 'required|email',
            'cli_contrasena' => 'required|string|min:8',
            'cli_telefono' => 'required|string',
            'cli_tipo_cliente' => 'required|string',
            'cli_calle' => 'required|string',
            'cli_numero_exterior' => 'required|string',
            'cli_numero_interior' => 'nullable|string',
            'cli_colonia' => 'required|string',
            'cli_ciudad' => 'required|string',
            'cli_estado' => 'required|string',
            'cli_datos_facturacion' => 'nullable|string',
        ];
    }
}


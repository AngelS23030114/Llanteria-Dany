<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cli_nombre' => 'sometimes|required|string',
            'cli_ap_paterno' => 'sometimes|required|string',
            'cli_ap_mater' => 'sometimes|required|string',
            'cli_correo' => 'sometimes|required|email',
            'cli_contrasena' => 'sometimes|required|string|min:8',
            'cli_telefono' => 'sometimes|required|string',
            'cli_tipo_cliente' => 'sometimes|required|string',
            'cli_calle' => 'sometimes|required|string',
            'cli_numero_exterior' => 'sometimes|required|string',
            'cli_numero_interior' => 'sometimes|nullable|string',
            'cli_colonia' => 'sometimes|required|string',
            'cli_ciudad' => 'sometimes|required|string',
            'cli_estado' => 'sometimes|required|string',
            'cli_datos_facturacion' => 'sometimes|nullable|string',
        ];
    }
}



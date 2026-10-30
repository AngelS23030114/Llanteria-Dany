<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prov_nombre' => 'sometimes|required|string',
            'prov_ap_paterno' => 'sometimes|required|string',
            'prov_ap_mater' => 'sometimes|required|string',
            'prov_correo_contacto' => 'sometimes|required|email',
            'prov_telefono' => 'sometimes|required|string',
            'prov_telefono_agente' => 'sometimes|required|string',
            'prov_calle' => 'sometimes|required|string',
            'prov_numero_exterior' => 'sometimes|required|string',
            'prov_numero_interior' => 'sometimes|nullable|string',
            'prov_colonia' => 'sometimes|required|string',
            'prov_ciudad' => 'sometimes|required|string',
            'prov_estado' => 'sometimes|required|string',
            'prov_dias_entrega' => 'sometimes|required|integer',
            'prov_credito' => 'sometimes|required|numeric',
        ];
    }
}


<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prov_nombre' => 'required|string',
            'prov_ap_paterno' => 'required|string',
            'prov_ap_mater' => 'required|string',
            'prov_correo_contacto' => 'required|email',
            'prov_telefono' => 'required|string',
            'prov_telefono_agente' => 'required|string',
            'prov_calle' => 'required|string',
            'prov_numero_exterior' => 'required|string',
            'prov_numero_interior' => 'nullable|string',
            'prov_colonia' => 'required|string',
            'prov_ciudad' => 'required|string',
            'prov_estado' => 'required|string',
            'prov_dias_entrega' => 'required|integer',
            'prov_credito' => 'required|numeric',
        ];
    }
}


<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prod_marca' => 'required|string',
            'prod_subtipo' => 'required|string',
            'prod_medida' => 'required|string',
            'prod_precio_sin_iva' => 'required|numeric',
            'prod_iva' => 'required|numeric',
            'prod_precio_publico' => 'required|numeric',
            'prod_stock' => 'required|integer',
            'prod_descuento_1' => 'sometimes|numeric',
            'prod_descuento_2' => 'sometimes|numeric',
            'prod_descuento_3' => 'sometimes|numeric',
            'prod_id_proveedor' => 'required|exists:proveedores,prov_id_proveedor',
        ];
    }
}


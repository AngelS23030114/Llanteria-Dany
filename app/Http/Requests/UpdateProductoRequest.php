<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prod_marca' => 'sometimes|required|string',
            'prod_subtipo' => 'sometimes|required|string',
            'prod_medida' => 'sometimes|required|string',
            'prod_precio_sin_iva' => 'sometimes|required|numeric',
            'prod_iva' => 'sometimes|required|numeric',
            'prod_precio_publico' => 'sometimes|required|numeric',
            'prod_stock' => 'sometimes|required|integer',
            'prod_descuento_1' => 'sometimes|numeric',
            'prod_descuento_2' => 'sometimes|numeric',
            'prod_descuento_3' => 'sometimes|numeric',
            'prod_id_proveedor' => 'sometimes|required|exists:proveedores,prov_id_proveedor',
        ];
    }
}


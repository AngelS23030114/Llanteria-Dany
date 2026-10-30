<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDetalleVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'det_ven_id_venta' => 'sometimes|required|exists:ventas,ven_id_venta',
            'det_ven_id_producto' => 'sometimes|required|exists:productos,prod_id_producto',
            'det_ven_precio' => 'sometimes|required|numeric',
            'det_ven_iva' => 'sometimes|required|numeric',
            'det_ven_cantidad' => 'sometimes|required|integer',
        ];
    }
}


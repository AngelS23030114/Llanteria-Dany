<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDetalleVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'det_ven_id_venta' => 'required|exists:ventas,ven_id_venta',
            'det_ven_id_producto' => 'required|exists:productos,prod_id_producto',
            'det_ven_precio' => 'required|numeric',
            'det_ven_iva' => 'required|numeric',
            'det_ven_cantidad' => 'required|integer',
        ];
    }
}


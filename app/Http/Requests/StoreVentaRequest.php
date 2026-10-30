<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ven_fecha' => 'sometimes|required|date',
            'ven_hora' => 'sometimes|required',
            'ven_forma_pago' => 'sometimes|required|string',
            'ven_id_ciente' => 'sometimes|required|exists:clientes,cli_id_cliente',
            'ven_id_empleado' => 'sometimes|required|exists:empleados,emp_id_empleado',
            'ven_subtotal' => 'sometimes|required|numeric',
            'ven_iva' => 'sometimes|required|numeric',
            'ven_total' => 'sometimes|required|numeric',
        ];
    }
}



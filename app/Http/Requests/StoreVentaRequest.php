<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ven_fecha' => 'required|date',
            'ven_hora' => 'required',
            'ven_forma_pago' => 'required|string',
            'ven_id_cliente' => 'required|exists:clientes,cli_id_cliente',
            'ven_id_empleado' => 'required|exists:empleados,emp_id_empleado',
            'ven_subtotal' => 'required|numeric',
            'ven_iva' => 'required|numeric',
            'ven_total' => 'required|numeric',
        ];
    }
}

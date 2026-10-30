<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'emp_nombre' => 'required|string',
            'emp_ap_paterno' => 'required|string',
            'emp_ap_mater' => 'required|string',
            'emp_correo' => 'required|email',
            'emp_contrasena' => 'required|string|min:8',
            'emp_telefono' => 'required|string',
            'emp_telefono_emergencia' => 'required|string',
            'emp_fecha_ingreso' => 'required|date',
        ];
    }
}

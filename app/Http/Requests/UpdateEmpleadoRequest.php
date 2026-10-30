<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'emp_nombre' => 'sometimes|required|string',
            'emp_ap_paterno' => 'sometimes|required|string',
            'emp_ap_mater' => 'sometimes|required|string',
            'emp_correo' => 'sometimes|required|email',
            'emp_contrasena' => 'sometimes|required|string|min:8',
            'emp_telefono' => 'sometimes|required|string',
            'emp_telefono_emergencia' => 'sometimes|required|string',
            'emp_fecha_ingreso' => 'sometimes|required|date',
        ];
    }
}


<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
     public function toArray(Request $request): array
    {
        return [
            'id' => $this->emp_id_empleado,
            'tipo' => 'empleado',
            'atributos' => [
                'nombre' => $this->emp_nombre,
                'apellido_paterno' => $this->emp_ap_paterno,
                'apellido_materno' => $this->emp_ap_mater,
                'correo' => $this->emp_correo,
                'telefono' => $this->emp_telefono,
                'telefono_emergencia' => $this->emp_telefono_emergencia,
                'fecha_ingreso' => $this->emp_fecha_ingreso,
            ],
        ];
    }
}

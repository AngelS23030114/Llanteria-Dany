<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProveedorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->prov_id_proveedor,
            'tipo' => 'proveedor',
            'atributos' => [
                'nombre' => $this->prov_nombre,
                'apellido_paterno' => $this->prov_ap_paterno,
                'apellido_materno' => $this->prov_ap_mater,
                'correo_contacto' => $this->prov_correo_contacto,
                'telefono' => $this->prov_telefono,
                'telefono_agente' => $this->prov_telefono_agente,
                'calle' => $this->prov_calle,
                'numero_exterior' => $this->prov_numero_exterior,
                'numero_interior' => $this->prov_numero_interior,
                'colonia' => $this->prov_colonia,
                'ciudad' => $this->prov_ciudad,
                'estado' => $this->prov_estado,
                'dias_entrega' => $this->prov_dias_entrega,
                'credito' => $this->prov_credito,
            ],
        ];
    }
}

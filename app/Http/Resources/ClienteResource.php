<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
  
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->cli_id_cliente,
            'tipo' => 'cliente',
            'atributos' => [
                'nombre' => $this->cli_nombre,
                'apellido_paterno' => $this->cli_ap_paterno,
                'apellido_materno' => $this->cli_ap_mater,
                'correo' => $this->cli_correo,
                'telefono' => $this->cli_telefono,
                'tipo_cliente' => $this->cli_tipo_cliente,
                'calle' => $this->cli_calle,
                'numero_exterior' => $this->cli_numero_exterior,
                'numero_interior' => $this->cli_numero_interior,
                'colonia' => $this->cli_colonia,
                'ciudad' => $this->cli_ciudad,
                'estado' => $this->cli_estado,
                'datos_facturacion' => $this->cli_datos_facturacion,
            ],
        ];
    }
}

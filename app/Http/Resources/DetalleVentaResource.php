<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleVentaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
     public function toArray(Request $request): array
    {
        return [
            'id' => $this->det_ven_id_detalle_vent,
            'tipo' => 'detalle_venta',
            'atributos' => [
                'id_venta' => $this->det_ven_id_venta,
                'id_producto' => $this->det_ven_id_producto,
                'precio' => $this->det_ven_precio,
                'iva' => $this->det_ven_iva,
                'cantidad' => $this->det_ven_cantidad,
            ],
        ];
    }
}

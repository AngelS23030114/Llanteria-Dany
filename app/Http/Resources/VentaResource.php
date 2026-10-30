<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class VentaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
     public function toArray(Request $request): array
    {
        return [
            'id' => $this->ven_id_venta,
            'tipo' => 'venta',
            'atributos' => [
                'fecha' => $this->ven_fecha,
                'hora' => $this->ven_hora,
                'forma_pago' => $this->ven_forma_pago,
                'id_cliente' => $this->ven_id_ciente,
                'id_empleado' => $this->ven_id_empleado,
                'subtotal' => $this->ven_subtotal,
                'iva' => $this->ven_iva,
                'total' => $this->ven_total,
            ],
        ];
    }
}

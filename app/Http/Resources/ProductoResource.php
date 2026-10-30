<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
  public function toArray(Request $request): array
    {
        return [
            'id' => $this->prod_id_producto,
            'tipo' => 'producto',
            'atributos' => [
                'marca' => $this->prod_marca,
                'subtipo' => $this->prod_subtipo,
                'medida' => $this->prod_medida,
                'precio_sin_iva' => $this->prod_precio_sin_iva,
                'iva' => $this->prod_iva,
                'precio_publico' => $this->prod_precio_publico,
                'stock' => $this->prod_stock,
                'descuento_1' => $this->prod_descuento_1,
                'descuento_2' => $this->prod_descuento_2,
                'descuento_3' => $this->prod_descuento_3,
                'id_proveedor' => $this->prod_id_proveedor,
            ],
        ];
    }
}

<?php

namespace App\Models;
use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    /** @use HasFactory<\Database\Factories\DetalleVentaFactory> */
    use HasFactory;

    protected $table = 'detalle_ventas';
    protected $primaryKey = 'det_ven_id_detalle_vent';
    public $timestamps = false;

    protected $fillable = [
        'det_ven_id_venta', 'det_ven_id_producto', 'det_ven_precio',
        'det_ven_iva', 'det_ven_cantidad'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'det_ven_id_venta', 'ven_id_venta');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'det_ven_id_producto', 'prod_id_producto');
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleVenta extends Model
{
    use SoftDeletes;
    protected $table = 'detalle_venta';

    protected $fillable = [
        'id_venta', 'producto_id', 'tipo', 'costo', 'id_detalle_venta' 
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'id_venta');
    }
}
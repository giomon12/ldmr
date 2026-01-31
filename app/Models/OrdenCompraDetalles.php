<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenCompraDetalles extends Model
{
    //
    protected $table = 'orden_compra_detalles';

    //Sin timestamps
    public $timestamps = false;

    //Relación con OrdenCompra
    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    //Relación con UnidadMedida
    public function unidadMedida()
    {
        return $this->belongsTo(UnidadMedida::class, 'id_unidad_medida');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenCompra extends Model
{
    //
    protected $table = 'ordenes_compra';

    //Relación con Proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    //Relación con proyectos
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    //Relación con ordenes de compra detalles
    public function detalles()
    {
        return $this->hasMany(OrdenCompraDetalles::class, 'orden_compra_id');
    }

    //Sin timestamps
    public $timestamps = false;
}

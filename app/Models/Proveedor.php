<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    //Sin timestamps
    public $timestamps = false;

    //Relación con Banco
    public function banco()
    {
        return $this->belongsTo(Banco::class, 'banco_id');
    }

    //Relación con OrdenCompra (si es necesario)
    public function ordenesCompra()
    {
        return $this->hasMany(OrdenCompra::class, 'proveedor_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnidadMedida extends Model
{
    //
    protected $table = 'unidad_medida';
    protected $fillable = [
        'nombre_unidad',
        'abreviacion',
    ];

    //Sin timestamps
    public $timestamps = false;

    //Relación con OrdenCompraDetalles
    public function ordenCompraDetalles()
    {
        return $this->hasMany(OrdenCompraDetalles::class, 'unidad_medida_id');
    }
}

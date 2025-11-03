<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inventario_productos extends Model
{
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_producto',
        'cantidad',
        'precio'
    ];

    public function lista_productos(){
        return $this->belongsTo(listado_productos::class, 'id_producto');
    }
}

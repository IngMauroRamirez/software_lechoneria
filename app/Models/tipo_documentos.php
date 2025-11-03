<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tipo_documentos extends Model
{
    protected $table = 'tipo_documentos';

    public function users_tipo_documentos()
    {
        return $this->hasMany(User::class, 'id_tipo_documento');
    }
}

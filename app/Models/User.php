<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'id_tipo_documento',
        'nro_documento',
        'email',
        'password',
        'id_rol',
        'estado'
    ];

    public function role()
    {
        return $this->belongsTo(roles::class, 'id_rol');
    }

    public function tipos_documentos()
    {
        return $this->belongsTo(tipo_documentos::class, 'id_tipo_documento');
    }


    /**
     * Scope para filtrar usuarios con joins y alias
    */
    public function scopeInformacionUsuario($query, $id_usuario = null, $id_cargo = null)
    {
        $query->select(
                'users.id as id_usuario',
                'users.name as nombre_usuario',
                'users.id_tipo_documento',
                'td.nombre_documento',
                'users.nro_documento',
                'users.email',
                'r.id as id_rol',
                'r.nombre as cargo',
                'users.estado'
            )
            ->leftJoin('tipo_documentos as td', 'users.id_tipo_documento', '=', 'td.id')
            ->leftJoin('roles as r', 'users.id_rol', '=', 'r.id');

        if (!empty($id_usuario)) {
            $query->where('users.id', $id_usuario);
        }

        if (!empty($id_cargo)) {
            $query->where('r.id', $id_cargo);
        }

        return $query;
    }


    /**
     * Los atributos que deben ocultarse para la serialización.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }



}

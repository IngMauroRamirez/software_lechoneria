<?php

namespace App\Http\Controllers\Usuarios;

/* llamado de controladores */
use App\Http\Controllers\Controller;

/* llamados de moldelos */
use App\Models\User;
use App\Models\roles;
use App\Models\tipo_documentos;

/* llamado de herramientas auxiliares. */
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsuariosController extends Controller
{
    /* Función para mostrar el panel de usuarios CRUD */
    public function PanelGestionUsuarios (){
        return view('usuarios.panel_usuarios');
    }

    /* Función para mostrar la vista de Registro de Usuarios */
    public function NuevoUsuario (){
        // extraemos los roles activos del sistema
        $listado_roles = roles::select('id', 'nombre')
        ->where('estado', 'Activo')->get();

        // extraemos los tipos de documentos disponibles
        $listado_tipos_documentos = tipo_documentos::select('id', 'nombre_documento')
        ->where('estado', 'Activo')->get();

        return view('usuarios.registro', compact('listado_roles', 'listado_tipos_documentos'));
    }

    /* Función para registrar los datos de un usuario nuevo */
    public function RegistroNuevoUsuario (Request $request){
        /* validamos que el nro de cedula que se va a registrar no esté en la bd */
        $request->validate(
            [
                'documento' => [Rule::unique(User::class, 'nro_documento')]
            ],
            [
                'documento.unique' => 'El número de documento ya está registrado en la base de datos.',
            ]
        );

        User::create([
            'name' => $request->nombre,
            'id_tipo_documento' => $request->tipo_documento,
            'nro_documento' => $request->documento,
            'email' => $request->correo,
            'password' => Hash::make($request->contrasena),
            'id_rol' => $request->rol,
            'created_at' => now(),
            'updated_at' => null
        ]);

        $respuesta = [
            'parametro' => 'creado',
            'mensaje' => 'Usuario creado exitosamente.'
        ];

        return response()->json($respuesta);
    }
    
    /* Función para mostrar la vista de Administración de Usuarios */
    public function AdministracionUsuarios (){
        // extraemos todo el listado de usuarios existentes
        $lista_usuarios = User::select('id as id_usuario', 'name as nombre_usuario')->get();

        // extraemos todo el listado de cargos existentes
        $lista_cargos = roles::select('id as id_cargo', 'nombre as nombre_cargo')->get();

        // extraemos los roles activos del sistema
        $listado_roles = roles::select('id', 'nombre')
        ->where('estado', 'Activo')->get();

        // extraemos los tipos de documentos disponibles
        $listado_tipos_documentos = tipo_documentos::select('id', 'nombre_documento')
        ->where('estado', 'Activo')->get();

        return view ('usuarios.administracion_usuarios', compact('lista_usuarios', 'lista_cargos', 'listado_roles', 'listado_tipos_documentos'));
    }

    /* Función para retornar la información del o los usuarios dependiendo del filtro */
    public function ConsultarUsuario (Request $request){
        // adquisición de datos
        $id_usuario = $request->lista_usuarios;
        $id_cargo = $request->lista_cargos;

        // consultamos la informacion
        $informacion_usuario = User::InformacionUsuario($id_usuario, $id_cargo)->get();
        
        return response()->json([
            'data' => $informacion_usuario
        ]);
    }

    /* Función para retornar la información específica de un usuario dependiendo de su id */
    public function  InformacionUsuario (Request $request){
        // adquisicion de datos
        $id_usuario = $request->id_usuario_seleccionado;

        // consultamos la informacion
        $array_informacion_usuario = User::InformacionUsuario($id_usuario, null)->get();
        
        $informacion_usuario = json_decode(json_encode($array_informacion_usuario, true));

        return $informacion_usuario;
    }

    /* Función para actualizar la información del usuario */
    public function ActualizarUsuario (Request $request){
        // Buscamos el id del usuario a actualizar
        $id_usuario_buscar = $request->bd_id_usuario;
        $usuario_actualizar = User::find($id_usuario_buscar);
        
        // Armamos el paquete de datos
        $datos_actualizar_info_usuario = [
            'name' => $request->nombre,
            'id_tipo_documento' => $request->tipo_documento,
            'nro_documento' => $request->documento,
            'email' => $request->correo,
            'id_rol' => $request->rol,
            'updated_at' => now()
        ];

        // Validamos que si el campo de contraseña viene lleno se asume que la contraseña se actualizará.
        if (!empty($request->contrasena)) {
            $datos_actualizar_info_usuario['password'] = Hash::make($request->contrasena);
        }

        $usuario_actualizar->update($datos_actualizar_info_usuario);

        $respuesta = [
            'parametro' => 'actualizado',
            'mensaje' => 'Información de usuario actualizada exitosamente.'
        ];

        return response()->json($respuesta);
    }

    /* Función para activar o inactivar un usuario */
    public function ActivarInactivarUsuario (Request $request){
        // Buscamos el id del usuario a actualizar
        $id_usuario_buscar = $request->id_usuario_seleccionado;
        $usuario_actualizar = User::find($id_usuario_buscar);

        // Definimos si estára activado o inactivado
        if ((int) $request->estado === 1) {
            $estado = 'Activo';
            $mensaje = 'El usuario fue activado';
        } else {
            $estado = 'Inactivo';
            $mensaje = 'El usuario fue desactivado';
        }
        
        // Armamos el paquete de datos
        $datos_actualizar_info_usuario = [
            'estado' => $estado,
            'updated_at' => now()
        ];

        $usuario_actualizar->update($datos_actualizar_info_usuario);

        $respuesta = [
            'parametro' => 'realizado',
            'mensaje' => $mensaje
        ];

        return response()->json($respuesta);
    }

    /* Función para eliminar un usuario */
    public function EliminarUsuario (Request $request){

        // Buscamos el id del usuario a actualizar
        $id_usuario_buscar = $request->id_usuario_seleccionado;
        $usuario_actualizar = User::find($id_usuario_buscar);

        if ($usuario_actualizar){
            $usuario_actualizar->delete();

            $respuesta = [
                'parametro' => 'eliminado',
                'mensaje' => 'El usuario ha sido borrado del sistema.'
            ];

            return response()->json($respuesta, 200);
        } else {
            $respuesta = [
                'parametro' => 'eliminado',
                'mensaje' => 'El usuario no se encuentra en la base de datos.'
            ];

            return response()->json($respuesta, 404);
        }
    }
}

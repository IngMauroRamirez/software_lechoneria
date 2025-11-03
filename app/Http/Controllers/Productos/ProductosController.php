<?php

namespace App\Http\Controllers\Productos;

/* llaamado de controladores */
use App\Http\Controllers\Controller;

/* llamado de modelos */
use App\Models\listado_productos;
use App\Models\inventario_productos;

/* llamado de herramientas auxiliares */
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    /* Función para mostrar el panel de usuarios CRUD */
    public function PanelGestionProductos (){
        return view('productos.panel_productos');
    }

    /* Función para mostrar la vista de Registro de Productos */
    public function NuevoProducto(){
        // extraemos el listado de productos activos
        $listado_productos = listado_productos::select('id', 'nombre')
        ->where('estado', 'Activo')->get();
        return view('productos.registro_productos', compact('listado_productos'));
    }

    /*  Función para registrar un nuevo producto */
    public function RegistroNuevoProducto (Request $request){

    }

}

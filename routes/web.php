<?php

use App\Http\Controllers\ProfileController;

/* Cargue de los controladores */
use App\Http\Controllers\Usuarios\UsuariosController;
use App\Http\Controllers\Productos\ProductosController;

use Illuminate\Support\Facades\Route;


/* INGRESO AL PANEL DEL USUARIO */
Route::get('/', function () {
    return view('index.panel_administrativo');
})->name('mostrarVistaPanelAdministrativo');

/* TODO LO RELACIONADO A LA GESTIÓN DE USUARIOS */
Route::controller(UsuariosController::class)->group(function(){
    /* Motrar vista del panel de gestión */
    Route::get('/PanelGestionUsuarios', 'PanelGestionUsuarios')->name('mostrarVistaPanelGestionUsuarios');
    /* Mostrar vista Registro de Usuario */
    Route::get('/NuevoUsuario', 'NuevoUsuario')->name('mostrarVistaCrearUsuario');
    /* Acción: Registro de nuevo usuario */
    Route::post('/registro-usuario', 'RegistroNuevoUsuario')->name('registro_usuario');
    /* Mostrar vista de Administración de Usuarios */
    Route::get('/AdministracionUsuarios', 'AdministracionUsuarios')->name('mostrarVistaAdministracionUsuarios');
    /* Acción: Traer la información del o los usuarios dependiendo del filtro */
    Route::post('/consultar_usuario', 'ConsultarUsuario')->name('consultar_usuario');
    /* Acción: Consulta información específica del usuario para editar */
    Route::post('/informacion_usuario', 'InformacionUsuario')->name('informacion_usuario');
    /* Acción: Actualizar informacion de usuario */
    Route::post('/actualizar-usuario', 'ActualizarUsuario')->name('actualizar_usuario');
    /* Acción: Activar o Inactivar usuario */
    Route::post('/act_inact-usuario', 'ActivarInactivarUsuario')->name('act_inact_usuario');
    /* Acción: Eliminar usuario */
    Route::post('/eliminar-usuario', 'EliminarUsuario')->name('eliminar_usuario');
});

/* TODO LO REFERENTE A LA GESTIÓN DE PRODUCTOS */
Route::controller(ProductosController::class)->group(function(){
    /* Mostrar vista del panel de gestión */
    Route::get('/PanelGestionProductos', 'PanelGestionProductos')->name('mostrarVistaPanelGestionProductos');
    /* Mostar vista Registro de Nuevo Producto */
    Route::get('/NuevoProducto', 'NuevoProducto')->name('mostrarVistaNuevoProducto');
    /* Acción: Registro de nuevo producto */
    Route::post('/registro-producto', 'RegistroNuevoProducto')->name('registro_producto');
});




/* Aqui para todo el tema del login ---> ACTUALMENTE NO FUNCIONAL */
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

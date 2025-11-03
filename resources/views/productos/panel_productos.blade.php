@extends('adminlte::page')
@section('title', 'Gestión Productos')

@section('content_header')
    <h2 class="text-center">Panel de Gestión Productos</h2>
@stop

@section('content')
  <div class="container cards-panel">
    <div class="row">
        <div class="col-5">
            <a href="{{ route('mostrarVistaPanelAdministrativo') }}"><img src="{{ asset(config('iconos.retorno_panel')) }}" class="retorno" alt="Retornar"> Regresar Panel Administrativo</a>
        </div>
    </div>
    <div class="row mt-3">
      <div class="col d-flex">
          <div class="card card-outline card-info w-100">
            <a href="{{ route('mostrarVistaNuevoProducto') }}">
              <div class="card-body d-flex justify-content-center align-items-center">
                  <img src="{{ asset(config('iconos.productos_nuevo_producto')) }}" class="iconos_panel" alt="Registro Venta Nueva">
              </div>
              <div class="card-footer nombre_opciones_panel">
                  <p>Registrar Nuevo</p>
              </div>
            </a>
          </div>
      </div>
      <div class="col d-flex">
        <div class="card card-outline card-info w-100">
          <a href="{{ route('mostrarVistaAdministracionUsuarios') }}">
            <div class="card-body d-flex justify-content-center align-items-center">
              <br>
              <img src="{{ asset(config('iconos.productos_gestion_productos')) }}" class="iconos_panel" alt="Ingreso Dashboard">
            </div>
            <div class="card-footer nombre_opciones_panel">
              <p>Administrar Productos</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
@stop
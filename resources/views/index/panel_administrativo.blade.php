@extends('adminlte::page')
@section('title', 'Panel Administrativo')

@section('content_header')
    {{-- <x-adminlte-profile-widget name="Lechonería: Nombre lechonería" theme="info" img="https://picsum.photos/id/1011/100">
      <x-adminlte-profile-col-item class="text-success border-right" icon="fas fa-lg fa-coins" title="Total Ventas" text="25" size=6 badge="success"/>
      <x-adminlte-profile-col-item class="text-primary" icon="fas fa-lg fa-list-ol" title="Invetario Productos" text="10" size=6 badge="primary"/>
    </x-adminlte-profile-widget> --}}
    <h2 class="text-center">Panel Administrativo</h2>
@stop

@section('content')
  <div class="container cards-panel">
    <div class="row">
      <div class="col d-flex">
        <div class="card card-outline card-info w-100">
          <div class="card-body d-flex justify-content-center align-items-center">
            <img src="{{ asset(config('iconos.administrativo_ventas')) }}" class="iconos_panel" alt="Registro Venta Nueva">
          </div>
          <div class="card-footer nombre_opciones_panel">
            <p>Nueva Venta</p>
          </div>
        </div>
      </div>
      <div class="col d-flex">
        <div class="card card-outline card-info w-100">
          <div class="card-body d-flex justify-content-center align-items-center">
            <br>
            <img src="{{ asset(config('iconos.administrativo_dashboard')) }}" class="iconos_panel" alt="Ingreso Dashboard">
          </div>
          <div class="card-footer nombre_opciones_panel">
            <p>Dashboard</p>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col d-flex">
        <div class="card card-outline card-info w-100">
          <a href="{{ route('mostrarVistaPanelGestionUsuarios') }}">
            <div class="card-body d-flex justify-content-center align-items-center">
              <img src="{{ asset(config('iconos.administrativo_gestion_usuarios')) }}" class="iconos_panel" alt="Registro Nuevo Usuario">
            </div>
            <div class="card-footer nombre_opciones_panel">
              <p>Usuarios</p>
            </div>
          </a>
        </div>
      </div>
      <div class="col d-flex">
        <div class="card card-outline card-info w-100">
          <a href="{{ route('mostrarVistaPanelGestionProductos') }}">
            <div class="card-body d-flex justify-content-center align-items-center">
              <img src="{{ asset(config('iconos.administrativo_gestion_productos')) }}" class="iconos_panel" alt="Agregar Nuevo Producto">
            </div>
            <div class="card-footer nombre_opciones_panel">
              <p>Productos</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
@stop

@section('js')
    <script src="js/panel.js"></script>
@stop
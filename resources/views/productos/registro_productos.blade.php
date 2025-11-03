@extends('adminlte::page')
@section('title', 'Registro Productos')
@section('css')
    <link rel="stylesheet" href="css/registro_productos.css">
@stop
@section('content_header')
    <div class="container">
        <div class="row">
            <div class="col-5">
                <a href="{{ route('mostrarVistaPanelGestionProductos') }}"><img src="{{ asset(config('iconos.retorno_panel')) }}" class="retorno" alt="Retornar"> Regresar Panel Gestión Productos</a>
            </div>
        </div>
    </div>
@stop
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="formulario_contenedor">
                    <div class="insignia_registro">
                        <img src="{{ asset(config('iconos.insignia')) }}" alt="Cerdito">
                    </div>
                    <div class="burbuja comentario"><p>Los campos marcados con <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio"> son obligatorios</p></div>
                    <div class="formulario_contenido">
                        <h2 class="text-center"><b>Registro de Productos</b></h2>
                        <p class="opcional_obligatorio text-center">Los campos marcados con <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio" class="icono_obligatorio_mensaje"> son obligatorios</p>
                        <form id="form_nuevo_registro" data-url="{{ route('registro_producto') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="tipo_producto" class="col-form-label">Tipo de Producto <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Tipo Documento" class="obligatorio"></label>
                                        <select class="custom-select tipo_producto" name="tipo_producto" id="tipo_producto" required>
                                            <option></option>
                                            @foreach ($listado_productos as $productos)
                                                <option value="{{ $productos->id }}">{{ $productos->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        {{-- <label for="cantidad" class="col-form-label">Cantidad <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Tipo Documento" class="obligatorio"></label>
                                        <input type="text" name="" id="cantidad_plato"> --}}
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('js')
    <script src="js/registro_productos.js"></script>
@stop
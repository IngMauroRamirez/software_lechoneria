@extends('adminlte::page')
@section('title', 'Registro Usuarios')
@section('css')
    <link rel="stylesheet" href="css/registro_usuario.css">
@stop
@section('content_header')
    <div class="container">
        <div class="row">
            <div class="col-5">
                <a href="{{ route('mostrarVistaPanelGestionUsuarios') }}"><img src="{{ asset(config('iconos.retorno_panel')) }}" class="retorno" alt="Retornar"> Regresar Panel Usuarios</a>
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
                        <h2 class="text-center"><b>Registro de Usuario</b></h2>
                        <p class="opcional_obligatorio text-center">Los campos marcados con <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio" class="icono_obligatorio_mensaje"> son obligatorios</p>
                        <form id="form_nuevo_usuario" data-url="{{ route('registro_usuario') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="nombre" class="col-form-label">Nombres <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Nombre" class="obligatorio"></label>
                                        <input type="text" class="form-control form-control-border border-width-2" name="nombre" id="nombre" placeholder="Nombres completos" required>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="tipo_documento" class="col-form-label">Tipo de documento <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Tipo Documento" class="obligatorio"></label>
                                        <select class="custom-select tipo_documento" name="tipo_documento" id="tipo_documento" required>
                                            <option></option>
                                            @foreach ($listado_tipos_documentos as $documentos)
                                                <option value="{{ $documentos->id }}">{{ $documentos->nombre_documento }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="documento" class="col-form-label">Nro. de documento <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Documento" class="obligatorio"></label>
                                        <input type="number" class="form-control form-control-border border-width-2" name="documento" id="documento" placeholder="Número de documento"  required>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="correo" class="col-form-label">Correo <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Correo" class="obligatorio"></label>
                                        <input type="text" class="form-control form-control-border border-width-2" name="correo" id="correo" placeholder="Correo electrónico" required>
                                        <div class="invalid-feedback">Correo inválido</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="contrasena" class="col-form-label">Contraseña <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Contraseña" class="obligatorio"></label>
                                        <input type="text" class="form-control form-control-border border-width-2" name="contrasena" id="contrasena" placeholder="Contraseña" required>
                                        <div class="invalid-feedback">
                                            La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="rol" class="col-form-label">Cargo <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Cargo" class="obligatorio"></label>
                                        <select class="custom-select rol" name="rol" id="rol" required>
                                            <option></option>
                                            @foreach ($listado_roles as $rol)
                                                <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="" class="col-form-label transparente">registro</label>
                                        <button type="submit" id="btn_registrar_usuario" class="form-control btn btn_accion_formulario">Registrar</button>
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
    <script src="js/registro_usuarios.js"></script>
@stop
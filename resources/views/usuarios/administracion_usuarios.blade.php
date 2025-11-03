@extends('adminlte::page')
@section('title', 'Administración de Usuarios')
@section('css')
    <link rel="stylesheet" href="css/administracion_usuarios.css">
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
                <div class="formulario_contenedor_busqueda_usuario">
                    <div class="insignia_busqueda_usuario">
                        <img src="{{ asset(config('iconos.insignia')) }}" alt="Cerdito">
                    </div>
                    <div class="burbuja_busqueda_usuario comentario_busqueda_usuario"><p>Puedes filtrar tu búsqueda por Usuario o Cargo... o ¡ambos!</p></div>
                    <div class="formulario_contenido">
                        <p class="opcional_obligatorio_busqueda_usuario text-center">Puedes filtrar tu búsqueda por Usuario o Cargo... o ¡ambos!</p>
                        <form id="form_filtros_busqueda" data-url="{{ route('consultar_usuario') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="lista_usuarios">Usuario</label>
                                        <select class="custom-select lista_usuarios" name="lista_usuarios" id="lista_usuarios">
                                            <option></option>
                                            @foreach ($lista_usuarios as $usuario)
                                                <option value="{{ $usuario->id_usuario }}">{{ $usuario->nombre_usuario }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="lista_cargos">Cargo</label>
                                        <select class="custom-select lista_cargos" name="lista_cargos" id="lista_cargos">
                                            <option></option>
                                            @foreach ($lista_cargos as $cargo)
                                                <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre_cargo }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="" class="col-form-label transparente">buscar</label>
                                        <button type="submit" class="form-control btn btn_accion_formulario">Buscar</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <br>
        <br>
        {{-- resultados de la búsqueda en datatable --}}
        <div class="row">
            <div class="col-12">
                <p id="no_registros" class="text-center d-none">¡Lo siento! No existen registros que coincidan con tu búsqueda. Inténtalo nuevamente.</p>
                <div class="table-responsive d-none" id="tabla_usuarios">
                   <div class="convensiones_modulo_usuarios">
                        <div class="opcion">
                            <span>Tus opciones aquí:</span>
                        </div>
                        <div class="opcion">
                            <span>Editar Información</span>
                            <img src="{{ asset(config('iconos.editar')) }}" alt="">
                        </div>
                        <div class="opcion">
                            <span>Activar / Desactivar</span>
                            <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                <input type="checkbox" class="custom-control-input" id="check_visual" checked>
                                <label class="custom-control-label" for="check_visual"></label>
                            </div>
                        </div>
                        <div class="opcion">
                            <span>Eliminar Usuario</span>
                            <img src="{{ asset(config('iconos.eliminar')) }}" alt="">
                        </div>
                    </div>
                    <table id="resultados_usuario" class="display table-striped" style="width:100%"
                        data-icon-editar="{{ asset(config('iconos.editar')) }}"
                        data-icon-eliminar="{{ asset(config('iconos.eliminar')) }}"
                    >
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo de Documento</th>
                                <th>Nro. de Documento</th>
                                <th>Correo</th>
                                <th>Cargo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        {{-- modal edicion de usuario --}}
        <x-adminlte-modal class="modales" id="editar_usuario" title="Edición Usuario" size='lg' disable-animations>
            <div class="row">
                <div class="col-12 formulario_contenido">
                    <p class="text-center">Recuerda: Los campos marcados con <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio" class="obligatorio"> son obligatorios.</p>
                    <div class="mensaje_importante">
                        <div class="mensaje">
                            <img src="{{ asset(config('iconos.importante')) }}" class="importante" alt="">
                            <p>
                                Por razones de seguridad la contraseña está encriptada y no se muestra. 
                                Si necesita cambiar la clave solo escriba una nueva.
                            </p>
                        </div>
                    </div>
                    <form id="form_editar_usuario" data-url="{{ route('actualizar_usuario') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="nombre" class="col-form-label">Nombres <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Nombre" class="obligatorio_modal"></label>
                                    <input type="text" class="form-control form-control-border border-width-2" name="nombre" id="nombre" placeholder="Nombres completos" required>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="tipo_documento" class="col-form-label">Tipo de documento <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Tipo Documento" class="obligatorio_modal"></label>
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
                                    <label for="documento" class="col-form-label">Nro. de documento <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Documento" class="obligatorio_modal"></label>
                                    <input type="number" class="form-control form-control-border border-width-2" name="documento" id="documento" placeholder="Número de documento"  required>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="correo" class="col-form-label">Correo <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Correo" class="obligatorio_modal"></label>
                                    <input type="text" class="form-control form-control-border border-width-2" name="correo" id="correo" placeholder="Correo electrónico" required>
                                    <div class="invalid-feedback">Correo inválido</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="contrasena" class="col-form-label">Contraseña</label>
                                    <input type="text" class="form-control form-control-border border-width-2" name="contrasena" id="contrasena" placeholder="Contraseña">
                                    <div class="invalid-feedback">
                                        La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo.
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="rol" class="col-form-label">Cargo <img src="{{ asset(config('iconos.obligatorio')) }}" alt="Obligatorio Cargo" class="obligatorio_modal"></label>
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
                                    <div class="d-none">
                                        <input type="text" name="bd_id_usuario" id="bd_id_usuario">
                                    </div>
                                    <label for="" class="col-form-label transparente">actualizarinfo</label>
                                    <button type="submit" id="btn_actualizar_usuario" class="form-control btn btn_accion_formulario">Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <x-slot name="footerSlot">
                <x-adminlte-button class="btn_accion_formulario" label="Cerrar" data-dismiss="modal"/>
            </x-slot>
        </x-adminlte-modal>
    </div>
@stop
@section('js')
    <script src="js/administracion_usuarios.js"></script>

@stop

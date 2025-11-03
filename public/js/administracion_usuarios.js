$(document).ready(function(){
    /* select2 de cargo */
    $(".lista_usuarios").select2({
        placeholder: 'Seleccione una opción',
        theme: 'bootstrap4',
        width: '100%'
    });

    /* select2 de lista de cargos */
    $(".lista_cargos").select2({
        placeholder: 'Seleccione una opción',
        theme: 'bootstrap4',
        width: '100%'
    });

    /* select2 de cargo */
    $(".rol").select2({
        placeholder: 'Seleccione una opción',
        theme: 'bootstrap4',
        width: '100%'
    });

    /* select2 de tipo de documento */
    $(".tipo_documento").select2({
        placeholder: 'Seleccione una opción',
        theme: 'bootstrap4',
        width: '100%'
    });

    /* DataTable para el resultado de consulta de usuarios. */
    const $tabla_usuarios = $('#resultados_usuario');
    const ICONOS = {
        editar: $tabla_usuarios.data('icon-editar'),
        eliminar: $tabla_usuarios.data('icon-eliminar')
    }
    let tabla_usuarios = $("#resultados_usuario").DataTable({
        lengthChange: false,
        ordering: false,
        searching: false,
        columns: [
            { data: 'nombre_usuario' },
            { data: 'nombre_documento' },
            { data: 'nro_documento', type: 'string' },
            { data: 'email' },
            { data: 'cargo' },
            { data: 'estado' },
            {
                data: null,
                render: function (data, type, row){
                    // let editar = `<i class="fas fa-pencil-alt text-primary btn-editar" data-id="${row.id_usuario}" title="Editar"></i>`;
                    let editar = `<img src="${ICONOS.editar}" class="iconos_edicion" id="btn_editar_usuario_${row.id_usuario}" data-id_usuario="${row.id_usuario}" data-toggle="modal" data-target="#editar_usuario" alt="Editar Información Usuario">`;
                    
                    let seleccionado = '';
                    if(row.estado == "Activo"){
                        seleccionado = 'checked';
                    }
                    let act_inact = `<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="act_inact_usuario_${row.id_usuario}" data-id_usuario="${row.id_usuario}" ${seleccionado}>
                                        <label class="custom-control-label" for="act_inact_usuario_${row.id_usuario}"></label>
                                    </div>
                    `;

                    let eliminar = `<img src="${ICONOS.eliminar}" class="iconos_edicion" id="btn_eliminar_usuario_${row.id_usuario}" data-id_usuario="${row.id_usuario}" style="margin-left: -4px;" alt="Eliminar Usuario">`;
                    
                    return `<div style="display: flex; align-items: center; gap: 6px;">${editar} ${act_inact} ${eliminar}</div>`;
                }
            }
        ],
        scrollX: true,
         language: {
            info: "Visualizando _TOTAL_ registros de un total de _MAX_ registros",
            infoEmpty: "Visualizando 0 registros de un total de 0 registros",
            emptyTable: "No existen registros actualmente.",
            zeroRecords: "No se encontraron resultados para su búsqueda"
        },
    });

    /* Recolección de datos de filtro de búsqueda */
    $("#form_filtros_busqueda").submit(function(evento){
        evento.preventDefault();
        
        let datos_formulario = $(this).serialize();
        let url_formulario_busqueda_usuarios = $(this).data('url');

        $.ajax({
            url: url_formulario_busqueda_usuarios,
            method: 'POST',
            data: datos_formulario,
            success: function(response){
                if (parseInt(response.data.length) > 0) {
                    tabla_usuarios.clear().rows.add(response.data).draw();
                    $("#tabla_usuarios").removeClass('d-none');
                    $("#no_registros").addClass('d-none');
                }else{
                    $("#tabla_usuarios").addClass('d-none');
                    $("#no_registros").removeClass('d-none');
                }
            }
        });
    });

    var btn_actualizar_usuario = $("#btn_actualizar_usuario");

    /* Validación para el correo electrónico */
    $("#correo").on('input', function(){
        var correo = $(this).val();
        var correoRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (!correoRegex.test(correo)) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').show();
            btn_actualizar_usuario.prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').hide();
            btn_actualizar_usuario.prop('disabled', false);
        }
    });

    /* Validación para la contraseña */
    $('#contrasena').on('input', function () {
        var clave = $(this).val();
        var claveRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9])[\S]{8,}$/;

        if (!claveRegex.test(clave)) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').show();
            btn_actualizar_usuario.prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').hide();
            btn_actualizar_usuario.prop('disabled', false);
        }
    });

    /* Captura del token */
    let token = $('input[name="_token"]').val();

    /* Funcionalidad para traer la info del usuario antes de la apertura del modal */
    $(document).on('mouseover', "[id^='btn_editar_usuario_']", function(){
        // extraemos el id del usuario seleccionado
        let id_usuario = $(this).data('id_usuario');
        
        let datos_info_usuario = {
            '_token': token,
            'id_usuario_seleccionado' : id_usuario
        };
        
        // consultamos y seteamos la información
        $.ajax({
            url: '/informacion_usuario',
            method: 'POST',
            data: datos_info_usuario,
            success: function(response){
                $("#editar_usuario .modal-title").text("Edición Usuario: " + response[0].nombre_usuario);
                $("#nombre").val(response[0].nombre_usuario);
                $("#tipo_documento").val(response[0].id_tipo_documento).trigger('change');
                $("#documento").val(response[0].nro_documento);
                $("#correo").val(response[0].email);
                $("#rol").val(response[0].id_rol).trigger('change');
                // asignamos el id del usuario para poder así actualizar la info
                $("#bd_id_usuario").val(response[0].id_usuario);
            }
        });
    });

    /* Envío de datos para actualizar la informacion */
    $("#form_editar_usuario").submit(function(evento){
        evento.preventDefault();

        /* adquisición de variables */
        let datos_formulario = $(this).serialize();
        let url_formulario_editar_usuario = $(this).data('url');

        /* 
            Envío de la información por ajax:

            success: si el usuario se actualiza de manera correcta mostrará el mensaje de confirmación
            y seteamos el formulario para un nuevo registro.

            error: detecta que el número de cédula ya está registrado en la base de datos
            no deja continuar con el registro.
        */

        $.ajax({
            url: url_formulario_editar_usuario,
            method: 'POST',
            data: datos_formulario, 
            success: function(response) {
                if(response.parametro == 'actualizado'){
                    $(document).Toasts('create', {
                        class: 'bg-success',
                        title: '¡Perfecto!',
                        body: response.mensaje,
                        autohide: true,
                        delay: 5000
                    });
                }
            },
            error: function(xhr) {
                if(xhr.status === 422){
                    let errores = xhr.responseJSON.errors;
                    for (let campo in errores) {
                        $(document).Toasts('create', {
                            class: 'bg-danger',
                            title: '¡Uy algo salió mal!',
                            body: errores[campo][0],
                            autohide: true,
                            delay: 5500
                        });
                        break;
                    }
                }
            }
        });
    });

    /* Funcionalidad para activar y/o inactivar un usuario */
    $(document).on('change', "[id^='act_inact_usuario_']", function(){
        // extraemos el id del usuario seleccionado y si esta seleccionado o no el checked
        let id_usuario = $(this).data('id_usuario');
        let decision = $(this).is(':checked') ? 1 : 0;

        // armamos el paquete de datos para enviar para enviar al controlador
        let datos_act_inact = {
            '_token': token,
            'id_usuario_seleccionado' : id_usuario,
            'estado': decision
        };
        
        $.ajax({
            url: '/act_inact-usuario',
            method: 'POST',
            data: datos_act_inact,
            success: function(response){
                if(response.parametro == 'realizado'){
                    $(document).Toasts('create', {
                        class: 'bg-success',
                        title: '¡Perfecto!',
                        body: response.mensaje,
                        autohide: true,
                        delay: 5000
                    });
                }
            },
            error: function(xhr) {
                if(xhr.status === 422){
                    let errores = xhr.responseJSON.errors;
                    for (let campo in errores) {
                        $(document).Toasts('create', {
                            class: 'bg-danger',
                            title: '¡Uy algo salió mal!',
                            body: errores[campo][0],
                            autohide: true,
                            delay: 5500
                        });
                        break;
                    }
                }
            }
        });
    });

    /* Funcionalidad para eliminar un usuario */
    $(document).on('click', "[id^='btn_eliminar_usuario_']", function(){
        // extraemos el id del usuario seleccionado 
        let id_usuario = $(this).data('id_usuario');

        // armamos el paquete de datos para enviar para enviar al controlador
        let datos_eliminar = {
            '_token': token,
            'id_usuario_seleccionado' : id_usuario,
        };

        $.ajax({
            url: '/eliminar-usuario',
            method: 'POST',
            data: datos_eliminar,
            success: function(response){
                if(response.parametro == 'eliminado'){
                    $(document).Toasts('create', {
                        class: 'bg-success',
                        title: '¡Perfecto!',
                        body: response.mensaje,
                        autohide: true,
                        delay: 5000
                    });
                }
            },
            error: function(xhr) {
                let response = xhr.responseJSON;
                $(document).Toasts('create', {
                    class: 'bg-danger',
                    title: '¡Uy algo salió mal!',
                    body: response.mensaje ?? 'Error desconocido',
                    autohide: true,
                    delay: 5500
                });
            }
        });
    });
});
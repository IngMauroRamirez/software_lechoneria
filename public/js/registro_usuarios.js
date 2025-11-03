$(document).ready(function(){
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

    var btn_registrar_usuario = $("#btn_registrar_usuario");

    /* Validación para el correo electrónico */
    $("#correo").on('input', function(){
        var correo = $(this).val();
        var correoRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (!correoRegex.test(correo)) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').show();
            btn_registrar_usuario.prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').hide();
            btn_registrar_usuario.prop('disabled', false);
        }
    });

    /* Validación para la contraseña */
    $('#contrasena').on('input', function () {
        var clave = $(this).val();
        var claveRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9])[\S]{8,}$/;

        if (!claveRegex.test(clave)) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').show();
            btn_registrar_usuario.prop('disabled', true);
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').hide();
            btn_registrar_usuario.prop('disabled', false);
        }
    });

    /* Envío de datos al controlador */
    $("#form_nuevo_usuario").submit(function(evento){
        evento.preventDefault();

        /* adquisición de variables */
        let datos_formulario = $(this).serialize();
        let url_formulario = $(this).data('url');

        /* 
            Envío de la información por ajax:

            success: si el usuario se creo de manera correcta mostrará el mensaje de confirmación
            y seteamos el formulario para un nuevo registro.

            error: detecta que el número de cédula ya está registrado en la base de datos
            no deja continuar con el registro.
        */

        $.ajax({
            url: url_formulario,
            method: 'POST',
            data: datos_formulario, 
            success: function(response) {
                
                if(response.parametro == 'creado'){
                    $(document).Toasts('create', {
                        class: 'bg-success',
                        title: '¡Perfecto!',
                        body: response.mensaje,
                        autohide: true,
                        delay: 5000
                    });

                    $("#form_nuevo_usuario")[0].reset();
                    $('#rol').val(null).trigger('change');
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
})
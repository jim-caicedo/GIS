$(document).ready(function(){
    console.log("READY FUNCIONA");

    //horientación señales
    $(document).on("change","#horientacion",function(){
        let id = $(this).val();
        console.log("servidor dice: "+id);
        let url=$(this).attr("data-url");
        $.ajax({
            url: url,
            type:"POST",
            data:{
                id:id,
            },
            success:function(data){
                $("#senales").html(data);
            }
        });
    });

    let usuarioIdSeleccionado = null;

    $(document).on("click", ".btnInhabilitar", function () {
        usuarioIdSeleccionado = $(this).data('id');
    });

    $(document).on("click", "#confirmarEliminar", function () {
        let modulo = $(this).data("modulo");
        let controlador = $(this).data("controlador");
        let funcion = $(this).data("funcion");

        $.ajax({
            url: 'ajax.php',
            type: 'GET',
            data: {
                modulo: modulo,
                controlador: controlador,
                funcion: funcion,
                id: usuarioIdSeleccionado
            },
            success: function (response) {
                console.log("Respuesta del servidor:", response);
                $('#exampleModal').modal('hide');

                let $span = $('a.btnInhabilitar[data-id="' + usuarioIdSeleccionado + '"]')
                    .closest('tr')
                    .find('td span[data-estado]');

                let estadoActual = $span.text().trim();
                let nuevoEstado = (estadoActual === "Activo") ? "Inactivo" : "Activo";
                $span.text(nuevoEstado).attr('data-estado', nuevoEstado);
            }


        });
    });

    // Validaciones de fecha
    $(document).on("change", "#fechaInicio, #fechaFin", function () {
        const today = new Date().toISOString().split('T')[0];
        const inicio = $("#fechaInicio").val();
        const fin = $("#fechaFin").val();

        if (inicio && inicio > today) {
            alert("La fecha de inicio no puede ser posterior a hoy.");
            $("#fechaInicio").val("");
        }

        if (fin && fin > today) {
            alert("La fecha final no puede ser posterior a hoy.");
            $("#fechaFin").val("");
        }

        if (inicio && fin && inicio > fin) {
            alert("La fecha final no puede ser menor que la fecha de inicio.");
            $("#fechaFin").val("");
        }
    });



    //primera mayuscula
    $(document).on("input", ".mayuscula", function() {
        function PrimerMayuscula(str) {
            if (str.length === 0) return str;
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
        let nombre = $(this).val();
        let nombreCapitalizado = PrimerMayuscula(nombre);
        $(this).val(nombreCapitalizado);
    });

    //alfanumerico
    $(document).on("input", ".alfanumerico", function() {
        // Expresión regular que permite solo letras (mayúsculas, minúsculas) y números
        var regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ0-9\s]*$/;

        let valor = $(this).val();

        if (!regex.test(valor)) {
            $(this).val(valor.slice(0, -1));
        }
    });

    //nuip
    $(document).on("input", ".nuip", function () {
        let $input = $(this);
        let valor = $input.val();

        // Elimina todo lo que no sea dígito
        valor = valor.replace(/\D/g, '');

        // Limita a 12 caracteres
        if (valor.length > 12) {
            valor = valor.substring(0, 12);
        }

        $input.val(valor);

        // Validación en tiempo real
        if (valor.length >= 6) {
            $input.removeClass("is-invalid");
        }
    });

    $(document).on("blur", ".nuip", function () {
        let $input = $(this);
        let valor = $input.val();

        if (valor.length < 6) {
            $input.addClass("is-invalid");
        } else {
            $input.removeClass("is-invalid");
        }
    });



    //validar clave
    $(document).on("blur", ".validarClave", function() {
        function validarClave(clave) {
            const regex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*()_+.,])[A-Za-z\d!@#$%^&*()_+.,]{6,}$/;
            return regex.test(clave);
        }

        let clave = $(this).val();
        let mensajeValidacion = $(this).next('.mensaje-validacion'); // Opcional si quieres mostrar mensajes en un div

        // Buscar los botones submit
        let botonesSubmit = $("button[type='submit'], input[type='submit']");

        if (!validarClave(clave)) {
            alert("- La clave debe tener al menos 6 caracteres\n- Incluir letras\n- Incluir al menos un número\n- Incluir al menos un carácter especial como: !@#$%^&*()_+=.,");
            botonesSubmit.prop("disabled", true); // ❌ Desactivar botones submit
        } else {
            botonesSubmit.prop("disabled", false); // ✅ Activar botones submit
        }
    });


    //validar clave nueva
    $(document).on("input", "#new-password, #confirm-password", function () {
        let nueva = $("#new-password").val();
        let confirmar = $("#confirm-password").val();

        if (nueva.length > 0 && confirmar.length > 0) {
            if (nueva === confirmar) {
                $("#confirm-password").removeClass("is-invalid").addClass("is-valid");
            } else {
                $("#confirm-password").removeClass("is-valid").addClass("is-invalid");
            }
        } else {
            $("#confirm-password").removeClass("is-valid is-invalid");
        }
    });

    //solo letras
    $(document).on("input", ".soloLetras", function () {
        // Permite letras, acentos, ñ y espacios
        this.value = this.value.replace(/[^a-zA-ZÁÉÍÓÚáéíóúñÑ\s]/g, '');
    });

    //solonumeros positivos
    $(document).on("input", ".soloEnterosPositivos", function () {
        // Elimina cualquier carácter que no sea del 0 al 9
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    //validar correo
    $(document).on("input", ".validarCorreo", function () {
        const correo = $(this).val();
        const regexCorreo = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (!regexCorreo.test(correo)) {
            $(this).addClass('is-invalid').removeClass('is-valid');
        } else {
            $(this).addClass('is-valid').removeClass('is-invalid');
        }
    });



    //modal insertarUsuario
    $('#showModalBtn').on('click', function() {
        $('#modalContainer').load('ajax.php?modulo=usuario&controlador=Usuario&funcion=getModal', function() {
            const modal = new bootstrap.Modal(document.getElementById('myModal'));
            modal.show();
        });
    });

    // talbla dinamica de usuarios
    $('.tablaUsuarios').DataTable({
        language: {
            url: '../resources/dataTables/es-ES.json'
        }
    });
    $('.tablaReporte').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="bi bi-file-earmark-excel"></i> Exportar a Excel',
                className: 'btn btn-success',
                title: 'ReporteGIS',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ],
        language: {
                    url: '../resources/dataTables/es-ES.json'
        }
    });

    //mirar contraseña en el editar
    $('#toggle-password').click(function() {
        // Obtener el campo de contraseña
        var passwordField = $('#password');

        // Verificar si el tipo del campo es 'password'
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text'); // Cambiar a texto visible
        } else {
            passwordField.attr('type', 'password'); // Cambiar a contraseña oculta
        }
    });


    //agregar los lesionados si hay
    document.getElementById('reg_acc_lesionados').addEventListener('change', function () {
        if (this.value === 'true') {
            // Mostrar el modal con Bootstrap 5
            const modal = new bootstrap.Modal(document.getElementById('modalLesionados'));
            modal.show();
        }
    });




});



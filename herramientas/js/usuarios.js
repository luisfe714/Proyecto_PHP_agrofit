$(document).ready(function () {
    function filtrarOpcionesCentro(selector, idCentro, mensajeSelector, nombreTipo) {
        var lista = $(selector);
        var disponibles = 0;
        lista.val("");
        lista.find("option[data-centro]").each(function () {
            var coincide = idCentro !== ""
                && ($(this).attr("data-centro") === idCentro || $(this).attr("data-centro") === "0");
            $(this).prop("hidden", !coincide);
            if (coincide) {
                disponibles += 1;
            }
        });

        var mensaje = idCentro === ""
            ? "Seleccione un centro para ver las opciones de " + nombreTipo + "."
            : disponibles === 0
                ? "No hay opciones de " + nombreTipo + " asociadas a este centro."
                : "";
        $(mensajeSelector).text(mensaje);
    }

    $("#idCentroF_fk").on("change", function () {
        var idCentro = $(this).val();
        filtrarOpcionesCentro("#idRol", idCentro, "#mensajeRolesCentro", "roles");
        filtrarOpcionesCentro("#idCargo", idCentro, "#mensajeCargosCentro", "cargos");
        filtrarOpcionesCentro("#idArea_FK", idCentro, "#mensajeAreaCentro", "áreas");
    }).trigger("change");

    $("#btnGuardarUsuario").on("click", function () {
        var fechaRegistro = $("#fechaRegistroUsuario").val();
        var identificacion = $("#numeroIdentificacionUsuario").val().trim();
        var nombres = $("#nombresUsuario").val().trim();
        var apellidos = $("#apellidosUsuario").val().trim();
        var correo = $("#correoInstitucionalUsuario").val().trim();
        var estado = $("#estadoUsuario").val();
        var centro = $("#idCentroF_fk").val();
        var rol = $("#idRol").val();
        var cargo = $("#idCargo").val();
        var area = $("#idArea_FK").val();

        if (!fechaRegistro || !identificacion || !nombres || !apellidos || !correo
            || !estado || !centro || !rol) {
            Swal.fire({
                title: "Datos incompletos",
                text: "Complete la fecha, identificación, nombres, apellidos, correo, estado, centro y rol.",
                icon: "warning"
            });
            return;
        }

        var botonGuardar = $(this);
        botonGuardar.prop("disabled", true);

        $.ajax({
            url: "../controlador/usuariosControl.php",
            type: "POST",
            dataType: "json",
            data: {
                opcion: "crearUsuario",
                fechaRegistroUsuario: fechaRegistro,
                numeroIdentificacionUsuario: identificacion,
                nombresUsuario: nombres,
                apellidosUsuario: apellidos,
                correoInstitucionalUsuario: correo,
                estadoUsuario: estado,
                idCentroF_fk: centro,
                idRol: rol,
                idCargo: cargo,
                idArea_FK: area
            },
            success: function (respuesta) {
                if (respuesta.estado === "registrado") {
                    Swal.fire({
                        title: "Registro exitoso",
                        text: "El usuario se registró sin contraseña y no podrá iniciar sesión hasta que se le asigne una.",
                        icon: "success"
                    });
                    $("#numeroIdentificacionUsuario, #nombresUsuario, #apellidosUsuario, #correoInstitucionalUsuario").val("");
                    $("#estadoUsuario, #idCentroF_fk, #idRol, #idCargo, #idArea_FK").val("");
                    var fechaActual = new Date();
                    fechaActual.setMinutes(fechaActual.getMinutes() - fechaActual.getTimezoneOffset());
                    $("#fechaRegistroUsuario").val(fechaActual.toISOString().slice(0, 10));
                    $("#idCentroF_fk").trigger("change");
                } else if (respuesta.estado === "duplicado") {
                    Swal.fire({
                        title: "Usuario ya registrado",
                        text: "Ya existe un usuario con ese correo o número de identificación.",
                        icon: "warning"
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo registrar el usuario. Verifique los datos.",
                        icon: "error"
                    });
                }
            },
            error: function (xhr) {
                var estadoError = xhr.responseJSON && xhr.responseJSON.estado;
                var mensajeError = "No se pudo registrar el usuario (HTTP " + xhr.status + ").";

                if (estadoError === "datos_invalidos") {
                    mensajeError = "Revise los campos obligatorios y los valores seleccionados.";
                } else if (estadoError === "relacion_invalida") {
                    mensajeError = "El centro, rol, cargo o área seleccionado no es válido.";
                } else if (xhr.status === 401 || xhr.status === 403) {
                    mensajeError = "Su sesión no está activa. Inicie sesión nuevamente.";
                }

                Swal.fire({
                    title: "Error",
                    text: mensajeError,
                    icon: "error"
                });
            },
            complete: function () {
                botonGuardar.prop("disabled", false);
            }
        });
    });
});

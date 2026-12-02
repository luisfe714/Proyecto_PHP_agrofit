$(document).ready(function () {
    $("#btnGuardarArea").on("click", function () {
        var nombreArea = $("#nombreAreaIngreso").val().trim();
        var idCentro = $("#idCentro_FK").val();

        if (nombreArea === "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el nombre del área",
                icon: "warning"
            });
            return;
        }

        if (idCentro === "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe seleccionar un centro de formación",
                icon: "warning"
            });
            return;
        }

        var botonGuardar = $(this);
        botonGuardar.prop("disabled", true);

        $.ajax({
            url: "../controlador/areasControl.php",
            type: "POST",
            dataType: "json",
            data: {
                opcion: "crearArea",
                txtArea: nombreArea,
                idCentro_FK: idCentro
            },
            success: function (respuesta) {
                if (respuesta.estado === "registrada") {
                    Swal.fire({
                        title: "Registro exitoso",
                        text: "El área se registró con éxito.",
                        icon: "success"
                    });
                    $("#nombreAreaIngreso").val("");
                    $("#idCentro_FK").val("");
                } else if (respuesta.estado === "existente") {
                    Swal.fire({
                        title: "Área ya registrada",
                        text: "Esta área ya está registrada en la base de datos.",
                        icon: "warning"
                    });
                } else if (respuesta.estado === "centro_invalido") {
                    Swal.fire({
                        title: "Centro no válido",
                        text: "Seleccione un centro de formación válido.",
                        icon: "warning"
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo registrar el área. Verifique los datos e inténtelo de nuevo.",
                        icon: "error"
                    });
                }
            },
            error: function (xhr) {
                var estadoError = xhr.responseJSON && xhr.responseJSON.estado;
                var mensajeError = "No se pudo registrar el área (HTTP " + xhr.status + ").";

                if (estadoError === "datos_invalidos") {
                    mensajeError = "Verifique el nombre del área y el centro seleccionado.";
                } else if (estadoError === "centro_invalido") {
                    mensajeError = "El centro seleccionado no existe en la base de datos.";
                } else if (estadoError === "solicitud_invalida") {
                    mensajeError = "La solicitud de registro no es válida.";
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
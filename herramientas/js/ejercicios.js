$(document).ready(function () {
    $("#btnGuardarEjercicio").on("click", function () {
        var nombre = $("#nombre_ejercicio").val().trim();
        var descripcion = $("#descripcion").val().trim();
        var video = $("#video_demostracion").val().trim();
        var idMusculo = $("#idmusculo_FK").val();
        var idMaquina = $("#idmaquina_FK").val();

        if (nombre === "" || descripcion === "" || video === "") {
            Swal.fire({
                title: "Datos incompletos",
                text: "Ingrese el nombre, la descripción y el vídeo demostrativo.",
                icon: "warning"
            });
            return;
        }

        var botonGuardar = $(this);
        botonGuardar.prop("disabled", true);

        $.ajax({
            url: "../controlador/ejerciciosControl.php",
            type: "POST",
            dataType: "json",
            data: {
                opcion: "crearEjercicio",
                nombre_ejercicio: nombre,
                descripcion: descripcion,
                video_demostracion: video,
                idmusculo_FK: idMusculo,
                idmaquina_FK: idMaquina
            },
            success: function (respuesta) {
                if (respuesta.estado === "registrado") {
                    Swal.fire({
                        title: "Registro exitoso",
                        text: "El ejercicio se registró con éxito.",
                        icon: "success"
                    });
                    $("#nombre_ejercicio, #descripcion, #video_demostracion").val("");
                    $("#idmusculo_FK, #idmaquina_FK").val("");
                } else if (respuesta.estado === "existente") {
                    Swal.fire({
                        title: "Ejercicio ya registrado",
                        text: "Ya existe un ejercicio con ese nombre.",
                        icon: "warning"
                    });
                } else if (respuesta.estado === "maquina_invalida") {
                    Swal.fire({
                        title: "Máquina no válida",
                        text: "La máquina seleccionada ya no existe.",
                        icon: "warning"
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo registrar el ejercicio. Verifique los datos.",
                        icon: "error"
                    });
                }
            },
            error: function (xhr) {
                var estadoError = xhr.responseJSON && xhr.responseJSON.estado;
                var mensajeError = "No se pudo registrar el ejercicio (HTTP " + xhr.status + ").";

                if (estadoError === "datos_invalidos") {
                    mensajeError = "Verifique los campos y sus longitudes.";
                } else if (estadoError === "maquina_invalida") {
                    mensajeError = "La máquina seleccionada no existe.";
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

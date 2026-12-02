$(document).ready(function () {
    $("#btnGuardarRutina").on("click", function () {
        var nombre = $("#nombre_rutina").val().trim();
        var descripcion = $("#descripcion_rutina").val().trim();
        var objetivo = $("#objetivo_rutina").val();
        var nivel = $("#nivel_rutina").val();
        var series = $("#series").val().trim();
        var idEjercicio = $("#idejercicio_FK").val();

        if (nombre === "") {
            Swal.fire({
                title: "Datos incompletos",
                text: "Ingrese el nombre de la rutina.",
                icon: "warning"
            });
            return;
        }

        if (objetivo === "" || nivel === "") {
            Swal.fire({
                title: "Datos incompletos",
                text: "Seleccione el objetivo y el nivel de la rutina.",
                icon: "warning"
            });
            return;
        }

        var botonGuardar = $(this);
        botonGuardar.prop("disabled", true);

        $.ajax({
            url: "../controlador/rutinasControl.php",
            type: "POST",
            dataType: "json",
            data: {
                opcion: "crearRutina",
                nombre_rutina: nombre,
                descripcion_rutina: descripcion,
                objetivo_rutina: objetivo,
                nivel_rutina: nivel,
                series: series,
                idejercicio_FK: idEjercicio
            },
            success: function (respuesta) {
                if (respuesta.estado === "registrada") {
                    Swal.fire({
                        title: "Registro exitoso",
                        text: "La rutina se registró con éxito.",
                        icon: "success"
                    });
                    $("#nombre_rutina, #descripcion_rutina, #series").val("");
                    $("#objetivo_rutina, #nivel_rutina, #idejercicio_FK").val("");
                } else if (respuesta.estado === "existente") {
                    Swal.fire({
                        title: "Rutina ya registrada",
                        text: "Ya existe una rutina con ese nombre.",
                        icon: "warning"
                    });
                } else if (respuesta.estado === "ejercicio_invalido") {
                    Swal.fire({
                        title: "Ejercicio no válido",
                        text: "Seleccione un ejercicio existente.",
                        icon: "warning"
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo registrar la rutina. Verifique los datos.",
                        icon: "error"
                    });
                }
            },
            error: function (xhr) {
                var estadoError = xhr.responseJSON && xhr.responseJSON.estado;
                var mensajeError = "No se pudo registrar la rutina (HTTP " + xhr.status + ").";

                if (estadoError === "datos_invalidos") {
                    mensajeError = "Verifique el nombre, objetivo y nivel de la rutina.";
                } else if (estadoError === "ejercicio_invalido") {
                    mensajeError = "El ejercicio seleccionado no existe.";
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

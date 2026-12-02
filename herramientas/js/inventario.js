$(document).ready(function () {
    $("#btnGuardarMaquina").on("click", function () {
        var nombre = $("#nombre_maquina").val().trim();
        var descripcion = $("#descripcion_maquina").val().trim();
        var estado = $("#estado_maquina").val();
        var idEspacio = $("#idespacio_FK").val();

        if (nombre === "") {
            Swal.fire({
                title: "Datos incompletos",
                text: "Ingrese el nombre de la máquina.",
                icon: "warning"
            });
            return;
        }

        if (estado === "" || idEspacio === "") {
            Swal.fire({
                title: "Datos incompletos",
                text: "Seleccione el estado y el espacio de la máquina.",
                icon: "warning"
            });
            return;
        }

        var botonGuardar = $(this);
        botonGuardar.prop("disabled", true);

        $.ajax({
            url: "../controlador/inventarioControl.php",
            type: "POST",
            dataType: "json",
            data: {
                opcion: "crearMaquina",
                nombre_maquina: nombre,
                descripcion_maquina: descripcion,
                estado_maquina: estado,
                idespacio_FK: idEspacio
            },
            success: function (respuesta) {
                if (respuesta.estado === "registrada") {
                    Swal.fire({
                        title: "Registro exitoso",
                        text: "La máquina se registró con éxito.",
                        icon: "success"
                    });
                    $("#nombre_maquina, #descripcion_maquina").val("");
                    $("#estado_maquina, #idespacio_FK").val("");
                } else if (respuesta.estado === "existente") {
                    Swal.fire({
                        title: "Máquina ya registrada",
                        text: "Ya existe una máquina con ese nombre.",
                        icon: "warning"
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "No se pudo registrar la máquina. Verifique los datos.",
                        icon: "error"
                    });
                }
            },
            error: function (xhr) {
                var estadoError = xhr.responseJSON && xhr.responseJSON.estado;
                var mensajeError = "No se pudo registrar la máquina (HTTP " + xhr.status + ").";

                if (estadoError === "datos_invalidos") {
                    mensajeError = "Verifique el nombre, estado y espacio seleccionados.";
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

<?php
require_once __DIR__ . '/../include/antiIntruccion_and_Testin.php';

header('Content-Type: application/json; charset=utf-8');

function responderUsuario(string $estado, int $codigoHttp = 200): void
{
    http_response_code($codigoHttp);
    echo json_encode(['estado' => $estado], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderUsuario('solicitud_invalida', 405);
}

$opcion = $_POST['opcion'] ?? '';
$fecha = $_POST['fechaRegistroUsuario'] ?? '';
$identificacion = $_POST['numeroIdentificacionUsuario'] ?? '';
$nombres = $_POST['nombresUsuario'] ?? '';
$apellidos = $_POST['apellidosUsuario'] ?? '';
$correo = $_POST['correoInstitucionalUsuario'] ?? '';
$estado = $_POST['estadoUsuario'] ?? '';
$idCentroValor = $_POST['idCentroF_fk'] ?? '';
$idRolValor = $_POST['idRol'] ?? '';
$idCargoValor = $_POST['idCargo'] ?? '';
$idAreaValor = $_POST['idArea_FK'] ?? '';
$estadosPermitidos = ['Activo', 'Inactivo'];

if (!is_string($opcion) || $opcion !== 'crearUsuario'
    || !is_string($fecha) || !is_string($identificacion) || trim($identificacion) === ''
    || !is_string($nombres) || trim($nombres) === ''
    || !is_string($apellidos) || trim($apellidos) === ''
    || !is_string($correo) || !filter_var(trim($correo), FILTER_VALIDATE_EMAIL)
    || !is_string($estado) || !in_array($estado, $estadosPermitidos, true)
    || !is_string($idCentroValor) || !ctype_digit($idCentroValor) || (int) $idCentroValor < 1
    || !is_string($idRolValor) || !ctype_digit($idRolValor) || (int) $idRolValor < 1
    || !is_string($idCargoValor)
    || ($idCargoValor !== '' && (!ctype_digit($idCargoValor) || (int) $idCargoValor < 1))
    || !is_string($idAreaValor)
    || ($idAreaValor !== '' && (!ctype_digit($idAreaValor) || (int) $idAreaValor < 1))) {
    responderUsuario('datos_invalidos', 400);
}

$fechaValidada = DateTime::createFromFormat('!Y-m-d', $fecha);
if (!$fechaValidada || $fechaValidada->format('Y-m-d') !== $fecha) {
    responderUsuario('datos_invalidos', 400);
}

$identificacion = trim($identificacion);
$nombres = trim($nombres);
$apellidos = trim($apellidos);
$correo = trim($correo);
$idCentro = (int) $idCentroValor;
$idRol = (int) $idRolValor;
$idCargo = $idCargoValor === '' ? null : (int) $idCargoValor;
$idArea = $idAreaValor === '' ? null : (int) $idAreaValor;
$contrasena = null;

foreach ([$identificacion, $nombres, $apellidos, $correo] as $valor) {
    if (preg_match('/\A.{1,50}\z/us', $valor) !== 1) {
        responderUsuario('datos_invalidos', 400);
    }
}

require_once __DIR__ . '/../include/conex.php';

$transaccionIniciada = false;

try {
    $conexion->begin_transaction();
    $transaccionIniciada = true;

    $consultaCentro = $conexion->prepare(
        'SELECT idCentro FROM centros WHERE idCentro = ? LIMIT 1 FOR UPDATE'
    );
    $consultaCentro->bind_param('i', $idCentro);
    $consultaCentro->execute();
    $consultaCentro->store_result();
    $centroExiste = $consultaCentro->num_rows > 0;
    $consultaCentro->close();

    $consultaRol = $conexion->prepare(
        'SELECT idRol FROM rol
         WHERE idRol = ? AND (idCentro_FK = ? OR idCentro_FK IS NULL)
         LIMIT 1 FOR UPDATE'
    );
    $consultaRol->bind_param('ii', $idRol, $idCentro);
    $consultaRol->execute();
    $consultaRol->store_result();
    $rolExiste = $consultaRol->num_rows > 0;
    $consultaRol->close();

    $cargoExiste = true;
    if ($idCargo !== null) {
        $consultaCargo = $conexion->prepare(
            'SELECT idCargo FROM cargos
             WHERE idCargo = ? AND (idCentro_Fk = ? OR idCentro_Fk IS NULL)
             LIMIT 1 FOR UPDATE'
        );
        $consultaCargo->bind_param('ii', $idCargo, $idCentro);
        $consultaCargo->execute();
        $consultaCargo->store_result();
        $cargoExiste = $consultaCargo->num_rows > 0;
        $consultaCargo->close();
    }

    $areaExiste = true;
    if ($idArea !== null) {
        $consultaArea = $conexion->prepare(
            'SELECT idArea FROM area
             WHERE idArea = ? AND (idCentro_FK = ? OR idCentro_FK IS NULL)
             LIMIT 1 FOR UPDATE'
        );
        $consultaArea->bind_param('ii', $idArea, $idCentro);
        $consultaArea->execute();
        $consultaArea->store_result();
        $areaExiste = $consultaArea->num_rows > 0;
        $consultaArea->close();
    }

    if (!$centroExiste || !$rolExiste || !$cargoExiste || !$areaExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderUsuario('relacion_invalida', 400);
    }

    $consultaDuplicado = $conexion->prepare(
        'SELECT idUsuario FROM usuarios
         WHERE numeroIdentificacionUsuario = ? OR correoInstitucionalUsuario = ?
         LIMIT 1 FOR UPDATE'
    );
    $consultaDuplicado->bind_param('ss', $identificacion, $correo);
    $consultaDuplicado->execute();
    $consultaDuplicado->store_result();
    $usuarioExiste = $consultaDuplicado->num_rows > 0;
    $consultaDuplicado->close();

    if ($usuarioExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderUsuario('duplicado');
    }

    $insertarUsuario = $conexion->prepare(
        'INSERT INTO usuarios (
            fechaRegistroUsuario,
            numeroIdentificacionUsuario,
            nombresUsuario,
            apellidosUsuario,
            correoInstitucionalUsuario,
            contrasenaUsuario,
            estadoUsuario,
            idCentroF_fk,
            idRol,
            idCargo,
            idArea_FK
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insertarUsuario->bind_param(
        'sssssssiiii',
        $fecha,
        $identificacion,
        $nombres,
        $apellidos,
        $correo,
        $contrasena,
        $estado,
        $idCentro,
        $idRol,
        $idCargo,
        $idArea
    );
    $insertarUsuario->execute();
    $insertarUsuario->close();

    $conexion->commit();
    $transaccionIniciada = false;
    responderUsuario('registrado');
} catch (Throwable $e) {
    if ($transaccionIniciada) {
        try {
            $conexion->rollback();
        } catch (Throwable $errorRollback) {
            error_log('usuariosControl.php rollback: ' . $errorRollback->getMessage());
        }
    }

    error_log('usuariosControl.php: ' . $e->getMessage());
    responderUsuario('error_interno', 500);
}

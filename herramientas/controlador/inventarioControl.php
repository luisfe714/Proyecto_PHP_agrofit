<?php
require_once __DIR__ . '/../include/antiIntruccion_and_Testin.php';

header('Content-Type: application/json; charset=utf-8');

function responderInventario(string $estado, int $codigoHttp = 200): void
{
    http_response_code($codigoHttp);
    echo json_encode(['estado' => $estado], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderInventario('solicitud_invalida', 405);
}

$opcion = $_POST['opcion'] ?? '';
$nombre = $_POST['nombre_maquina'] ?? '';
$descripcion = $_POST['descripcion_maquina'] ?? '';
$estado = $_POST['estado_maquina'] ?? '';
$idEspacio = $_POST['idespacio_FK'] ?? '';

$estadosPermitidos = [
    'Disponible',
    'En mantenimiento',
    'Fuera de servicio',
];
$espaciosPermitidos = ['1', '2', '3', '4', '5'];

if (!is_string($opcion) || $opcion !== 'crearMaquina'
    || !is_string($nombre) || trim($nombre) === ''
    || !is_string($descripcion)
    || !is_string($estado) || !in_array($estado, $estadosPermitidos, true)
    || !is_string($idEspacio) || !in_array($idEspacio, $espaciosPermitidos, true)) {
    responderInventario('datos_invalidos', 400);
}

$nombre = trim($nombre);
$descripcion = trim($descripcion);
$descripcion = $descripcion === '' ? null : $descripcion;

foreach ([$nombre, $descripcion] as $valor) {
    if ($valor !== null && preg_match('/\A.{0,150}\z/us', $valor) !== 1) {
        responderInventario('datos_invalidos', 400);
    }
}
if ($nombre === '') {
    responderInventario('datos_invalidos', 400);
}

require_once __DIR__ . '/../include/conex.php';

$transaccionIniciada = false;

try {
    $conexion->begin_transaction();
    $transaccionIniciada = true;

    $consultaMaquina = $conexion->prepare(
        'SELECT idmaquinas FROM maquinas WHERE nombre_maquina = ? LIMIT 1 FOR UPDATE'
    );
    $consultaMaquina->bind_param('s', $nombre);
    $consultaMaquina->execute();
    $consultaMaquina->store_result();
    $maquinaExiste = $consultaMaquina->num_rows > 0;
    $consultaMaquina->close();

    if ($maquinaExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderInventario('existente');
    }

    $insertarMaquina = $conexion->prepare(
        'INSERT INTO maquinas
            (nombre_maquina, descripcion_maquina, estado_maquina, idespacio_FK)
         VALUES (?, ?, ?, ?)'
    );
    $insertarMaquina->bind_param(
        'ssss',
        $nombre,
        $descripcion,
        $estado,
        $idEspacio
    );
    $insertarMaquina->execute();
    $insertarMaquina->close();

    $conexion->commit();
    $transaccionIniciada = false;
    responderInventario('registrada');
} catch (Throwable $e) {
    if ($transaccionIniciada) {
        try {
            $conexion->rollback();
        } catch (Throwable $errorRollback) {
            error_log('inventarioControl.php rollback: ' . $errorRollback->getMessage());
        }
    }

    error_log('inventarioControl.php: ' . $e->getMessage());
    responderInventario('error_interno', 500);
}

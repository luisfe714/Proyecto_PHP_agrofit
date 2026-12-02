<?php
require_once __DIR__ . '/../include/antiIntruccion_and_Testin.php';

header('Content-Type: application/json; charset=utf-8');

function responderArea(string $estado, int $codigoHttp = 200): void
{
    http_response_code($codigoHttp);
    echo json_encode(['estado' => $estado], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderArea('solicitud_invalida', 405);
}

$opcion = $_POST['opcion'] ?? '';
$nombreArea = $_POST['txtArea'] ?? '';
$idCentroValor = $_POST['idCentro_FK'] ?? '';

if (!is_string($opcion) || $opcion !== 'crearArea'
    || !is_string($nombreArea) || trim($nombreArea) === ''
    || !is_string($idCentroValor) || !ctype_digit($idCentroValor)
    || (int) $idCentroValor < 1) {
    responderArea('datos_invalidos', 400);
}

$nombreArea = trim($nombreArea);
$idCentro = (int) $idCentroValor;
require_once __DIR__ . '/../include/conex.php';

$transaccionIniciada = false;

try {
    $conexion->begin_transaction();
    $transaccionIniciada = true;

    $consultaCentro = $conexion->prepare(
        'SELECT idCentro FROM centros WHERE idCentro = ? FOR UPDATE'
    );
    $consultaCentro->bind_param('i', $idCentro);
    $consultaCentro->execute();
    $consultaCentro->store_result();
    $centroExiste = $consultaCentro->num_rows > 0;
    $consultaCentro->close();

    if (!$centroExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderArea('centro_invalido', 400);
    }

    $consultaArea = $conexion->prepare(
        'SELECT idArea FROM area WHERE nombreArea = ? LIMIT 1 FOR UPDATE'
    );
    $consultaArea->bind_param('s', $nombreArea);
    $consultaArea->execute();
    $consultaArea->store_result();
    $areaExiste = $consultaArea->num_rows > 0;
    $consultaArea->close();

    if ($areaExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderArea('existente');
    }

    $insertarArea = $conexion->prepare(
        'INSERT INTO area (nombreArea, idCentro_FK) VALUES (?, ?)'
    );
    $insertarArea->bind_param('si', $nombreArea, $idCentro);
    $insertarArea->execute();
    $insertarArea->close();

    $conexion->commit();
    $transaccionIniciada = false;
    responderArea('registrada');
} catch (Throwable $e) {
    if ($transaccionIniciada) {
        try {
            $conexion->rollback();
        } catch (Throwable $errorRollback) {
            error_log('areasControl.php rollback: ' . $errorRollback->getMessage());
        }
    }

    error_log('areasControl.php: ' . $e->getMessage());
    responderArea('error_interno', 500);
}

<?php
require_once __DIR__ . '/../include/antiIntruccion_and_Testin.php';

header('Content-Type: application/json; charset=utf-8');

function responderEjercicio(string $estado, int $codigoHttp = 200): void
{
    http_response_code($codigoHttp);
    echo json_encode(['estado' => $estado], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderEjercicio('solicitud_invalida', 405);
}

$opcion = $_POST['opcion'] ?? '';
$nombre = $_POST['nombre_ejercicio'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$video = $_POST['video_demostracion'] ?? '';
$idMusculoValor = $_POST['idmusculo_FK'] ?? '';
$idMaquinaValor = $_POST['idmaquina_FK'] ?? '';
$musculosPermitidos = ['1', '2', '3', '4', '5'];

if (!is_string($opcion) || $opcion !== 'crearEjercicio'
    || !is_string($nombre) || trim($nombre) === ''
    || !is_string($descripcion) || trim($descripcion) === ''
    || !is_string($video) || trim($video) === ''
    || !is_string($idMusculoValor)
    || ($idMusculoValor !== '' && !in_array($idMusculoValor, $musculosPermitidos, true))
    || !is_string($idMaquinaValor)
    || ($idMaquinaValor !== '' && (!ctype_digit($idMaquinaValor) || (int) $idMaquinaValor < 1))) {
    responderEjercicio('datos_invalidos', 400);
}

$nombre = trim($nombre);
$descripcion = trim($descripcion);
$video = trim($video);
$idMusculo = $idMusculoValor === '' ? null : $idMusculoValor;
$idMaquina = $idMaquinaValor === '' ? null : (string) (int) $idMaquinaValor;

foreach ([$nombre, $descripcion, $video] as $valor) {
    if (preg_match('/\A.{1,50}\z/us', $valor) !== 1) {
        responderEjercicio('datos_invalidos', 400);
    }
}

require_once __DIR__ . '/../include/conex.php';

$transaccionIniciada = false;

try {
    $conexion->begin_transaction();
    $transaccionIniciada = true;

    $consultaEjercicio = $conexion->prepare(
        'SELECT idejercicio FROM ejercicios WHERE nombre_ejercicio = ? LIMIT 1 FOR UPDATE'
    );
    $consultaEjercicio->bind_param('s', $nombre);
    $consultaEjercicio->execute();
    $consultaEjercicio->store_result();
    $ejercicioExiste = $consultaEjercicio->num_rows > 0;
    $consultaEjercicio->close();

    if ($ejercicioExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderEjercicio('existente');
    }

    if ($idMaquina !== null) {
        $idMaquinaEntero = (int) $idMaquina;
        $consultaMaquina = $conexion->prepare(
            'SELECT idmaquinas FROM maquinas WHERE idmaquinas = ? LIMIT 1 FOR UPDATE'
        );
        $consultaMaquina->bind_param('i', $idMaquinaEntero);
        $consultaMaquina->execute();
        $consultaMaquina->store_result();
        $maquinaExiste = $consultaMaquina->num_rows > 0;
        $consultaMaquina->close();

        if (!$maquinaExiste) {
            $conexion->rollback();
            $transaccionIniciada = false;
            responderEjercicio('maquina_invalida', 400);
        }
    }

    $insertarEjercicio = $conexion->prepare(
        'INSERT INTO ejercicios
            (nombre_ejercicio, descripcion, video_demostracion, idmusculo_FK, idmaquina_FK)
         VALUES (?, ?, ?, ?, ?)'
    );
    $insertarEjercicio->bind_param(
        'sssss',
        $nombre,
        $descripcion,
        $video,
        $idMusculo,
        $idMaquina
    );
    $insertarEjercicio->execute();
    $insertarEjercicio->close();

    $conexion->commit();
    $transaccionIniciada = false;
    responderEjercicio('registrado');
} catch (Throwable $e) {
    if ($transaccionIniciada) {
        try {
            $conexion->rollback();
        } catch (Throwable $errorRollback) {
            error_log('ejerciciosControl.php rollback: ' . $errorRollback->getMessage());
        }
    }

    error_log('ejerciciosControl.php: ' . $e->getMessage());
    responderEjercicio('error_interno', 500);
}

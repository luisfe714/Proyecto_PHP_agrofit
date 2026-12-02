<?php
require_once __DIR__ . '/../include/antiIntruccion_and_Testin.php';

header('Content-Type: application/json; charset=utf-8');

function responderRutina(string $estado, int $codigoHttp = 200): void
{
    http_response_code($codigoHttp);
    echo json_encode(['estado' => $estado], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderRutina('solicitud_invalida', 405);
}

$opcion = $_POST['opcion'] ?? '';
$nombre = $_POST['nombre_rutina'] ?? '';
$descripcion = $_POST['descripcion_rutina'] ?? '';
$objetivo = $_POST['objetivo_rutina'] ?? '';
$nivel = $_POST['nivel_rutina'] ?? '';
$series = $_POST['series'] ?? '';
$idEjercicioValor = $_POST['idejercicio_FK'] ?? '';

$objetivosPermitidos = [
    'Ganar masa muscular',
    'Perder grasa o definición',
    'Recomposición corporal',
    'Aumentar la fuerza o potencia',
    'Mejorar resistencia',
];
$nivelesPermitidos = [
    'Principiante',
    'Intermedio',
    'Avanzado',
    'Experto',
    'Master',
];

if (!is_string($opcion) || $opcion !== 'crearRutina'
    || !is_string($nombre) || trim($nombre) === ''
    || !is_string($descripcion)
    || !is_string($objetivo) || !in_array($objetivo, $objetivosPermitidos, true)
    || !is_string($nivel) || !in_array($nivel, $nivelesPermitidos, true)
    || !is_string($series)
    || !is_string($idEjercicioValor)
    || ($idEjercicioValor !== '' && (!ctype_digit($idEjercicioValor) || (int) $idEjercicioValor < 1))) {
    responderRutina('datos_invalidos', 400);
}

$nombre = trim($nombre);
$descripcion = trim($descripcion);
$series = trim($series);
$descripcion = $descripcion === '' ? null : $descripcion;
$series = $series === '' ? null : $series;
$idEjercicio = $idEjercicioValor === '' ? null : (string) (int) $idEjercicioValor;

foreach ([$nombre, $descripcion, $series] as $valor) {
    if ($valor !== null && preg_match('/\A.{0,50}\z/us', $valor) !== 1) {
        responderRutina('datos_invalidos', 400);
    }
}
if ($nombre === '') {
    responderRutina('datos_invalidos', 400);
}

require_once __DIR__ . '/../include/conex.php';

$transaccionIniciada = false;

try {
    $conexion->begin_transaction();
    $transaccionIniciada = true;

    $consultaRutina = $conexion->prepare(
        'SELECT idrutina FROM rutinas WHERE nombre_rutina = ? LIMIT 1 FOR UPDATE'
    );
    $consultaRutina->bind_param('s', $nombre);
    $consultaRutina->execute();
    $consultaRutina->store_result();
    $rutinaExiste = $consultaRutina->num_rows > 0;
    $consultaRutina->close();

    if ($rutinaExiste) {
        $conexion->rollback();
        $transaccionIniciada = false;
        responderRutina('existente');
    }

    if ($idEjercicio !== null) {
        $idEjercicioEntero = (int) $idEjercicio;
        $consultaEjercicio = $conexion->prepare(
            'SELECT idejercicio FROM ejercicios WHERE idejercicio = ? LIMIT 1 FOR UPDATE'
        );
        $consultaEjercicio->bind_param('i', $idEjercicioEntero);
        $consultaEjercicio->execute();
        $consultaEjercicio->store_result();
        $ejercicioExiste = $consultaEjercicio->num_rows > 0;
        $consultaEjercicio->close();

        if (!$ejercicioExiste) {
            $conexion->rollback();
            $transaccionIniciada = false;
            responderRutina('ejercicio_invalido', 400);
        }
    }

    $insertarRutina = $conexion->prepare(
        'INSERT INTO rutinas
            (nombre_rutina, descripcion_rutina, objetivo_rutina, nivel_rutina, series, idejercicio_FK)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $insertarRutina->bind_param(
        'ssssss',
        $nombre,
        $descripcion,
        $objetivo,
        $nivel,
        $series,
        $idEjercicio
    );
    $insertarRutina->execute();
    $insertarRutina->close();

    $conexion->commit();
    $transaccionIniciada = false;
    responderRutina('registrada');
} catch (Throwable $e) {
    if ($transaccionIniciada) {
        try {
            $conexion->rollback();
        } catch (Throwable $errorRollback) {
            error_log('rutinasControl.php rollback: ' . $errorRollback->getMessage());
        }
    }

    error_log('rutinasControl.php: ' . $e->getMessage());
    responderRutina('error_interno', 500);
}

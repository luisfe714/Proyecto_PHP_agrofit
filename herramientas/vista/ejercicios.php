<?php
require_once '../include/antiIntruccion_and_Testin.php';
require_once '../include/conex.php';
$maquinas = $conexion->query(
	'SELECT idmaquinas, nombre_maquina FROM maquinas ORDER BY nombre_maquina'
);
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php require_once 'head.php'; ?> 		
		<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
	</head>
	<body class="bg-light" oncontextmenu="return false" onkeydown="return false">		
		<?php require_once 'hederMenu.php'; ?> 
		<!-- ================= INICIO CONTENIDO DE CADA PAGINA ================= -->
			<main class="col p-4 min-vh-100">
				<h1 class="h3">FORMULARIO DE EJERCICIOS</h1>
				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtRutina" class="form-label">Nombre del ejercicio</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtRutina" name="txtRutina"
									   placeholder="Escriba el nombre del ejercicio" onkeydown="event.stopPropagation()">
							</div>
							<div class="col-md-4 d-grid gap-2">
									<!--inicio de botones-->
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEjercicios">
									Nuevo ejercicio
								</button>
								<button type="button" class="btn btn-primary">
									Buscar
								</button>
								<!--cierre de botones-->
									<div class="modal fade" id="modalEjercicios" tabindex="-1" aria-labelledby="modalEjerciciosLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="modalEjerciciosLabel">Modal de Ejercicios</h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
												</div>
												<div class="modal-body">
													<div class="mb-3"> 
														<label for="nombre_ejercicio" class="col-form-label">Nombre del ejercicio:</label>
														<input type="text" id="nombre_ejercicio" name="nombre_ejercicio" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="descripcion" class="col-form-label">Descripción:</label>
														<input type="text" id="descripcion" name="descripcion" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="video_demostracion" class="col-form-label">Vídeo demostrativo:</label>
														<!-- <input type="file" id="recipient-name" name="recipient-name" class="form-control" style="cursor:pointer;" > -->
														<input type="text" id="video_demostracion" name="video_demostracion" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="idmusculo_FK" class="col-form-label">Músculos trabajados:</label>
														<select class="form-select" id="idmusculo_FK" name="idmusculo_FK">
															<option value="">Seleccione un músculo</option>
															<option value="1">Pectorales</option>
															<option value="2">Cuádriceps</option>
															<option value="3">Abdominales</option>
															<option value="4">Bíceps</option>
															<option value="5">Tríceps</option>
														</select>
													</div>
													<div class="mb-3"> 
														<label for="idmaquina_FK" class="col-form-label">Maquina:</label>
														<select class="form-select" id="idmaquina_FK" name="idmaquina_FK">
															<option value="">Seleccione una maquina</option>
															<?php while ($maquina = $maquinas->fetch_assoc()): ?>
																<option value="<?= (int) $maquina['idmaquinas'] ?>"><?= e($maquina['nombre_maquina']) ?></option>
															<?php endwhile; ?>
														</select>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
													<button type="button" class="btn btn-primary" id="btnGuardarEjercicio">Guardar cambios</button>
												</div>
											</div>
										</div>
									</div>
							</div>
						</div>
					</div> 
				</div>
			</main>
		<!-- ================= CIERRE CONTENIDO DE CADA PAGINA ================= -->
		<?php require_once 'fooderMenu.php'; ?> 
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script src="../js/ejercicios.js?v=<?= filemtime(__DIR__ . '/../js/ejercicios.js') ?>" defer></script>
	</body>
</html>
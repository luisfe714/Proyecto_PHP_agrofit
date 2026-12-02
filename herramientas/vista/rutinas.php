<?php
require_once '../include/antiIntruccion_and_Testin.php';
require_once '../include/conex.php';
$ejercicios = $conexion->query(
	'SELECT idejercicio, nombre_ejercicio FROM ejercicios ORDER BY nombre_ejercicio'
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
				<h1 class="h3">FORMULARIO DE INGRESO RUTINAS</h1>
				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtRutina" class="form-label">Nombre de la rutina</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtRutina" name="txtRutina"
									   placeholder="Escriba el nombre de la rutina" onkeydown="event.stopPropagation()">
							</div>
							<div class="col-md-4 d-grid gap-2">
									<!--inicio de botones-->
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRutinas">
									Nueva rutina
								</button>
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAsiRutinas">
									Asignar Rutinas
								</button>
								<button type="button" class="btn btn-primary">
									Buscar
								</button>
								<!--cierre de botones-->
									<div class="modal fade" id="modalRutinas" tabindex="-1" aria-labelledby="modalRutinasLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="modalRutinasLabel">Modal de Rutinas</h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
												</div>
												<div class="modal-body">
													<div class="mb-3"> 
														<label for="nombre_rutina" class="col-form-label">Nombre de la rutina:</label>
														<input type="text" id="nombre_rutina" name="nombre_rutina" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="descripcion_rutina" class="col-form-label">Descripción:</label>
														<input type="text" id="descripcion_rutina" name="descripcion_rutina" class="form-control" maxlength="50">
													</div>
													<div class="mb-3"> 
														<label for="objetivo_rutina" class="col-form-label">Objetivo:</label>
														<select class="form-select" id="objetivo_rutina" name="objetivo_rutina" required>
															<option value="">Seleccione un objetivo</option>
															<option value="Ganar masa muscular">Ganar masa muscular</option>
															<option value="Perder grasa o definición">Perder grasa o definición</option>
															<option value="Recomposición corporal">Recomposición corporal</option>
															<option value="Aumentar la fuerza o potencia">Aumentar la fuerza o potencia</option>
															<option value="Mejorar resistencia">Mejorar resistencia</option>
														</select>
													</div>
													<div class="mb-3"> 
														<label for="nivel_rutina" class="col-form-label">Nivel:</label>
														<select class="form-select" id="nivel_rutina" name="nivel_rutina" required>
															<option value="">Seleccione un nivel</option>
															<option value="Principiante">Principiante</option>
															<option value="Intermedio">Intermedio</option>
															<option value="Avanzado">Avanzado</option>
															<option value="Experto">Experto</option>
															<option value="Master">Master</option>
														</select>
													</div>
													<div class="mb-3"> 
														<label for="series" class="col-form-label">Series:</label>
														<input type="text" id="series" name="series" class="form-control" maxlength="50">
													</div>
													<div class="mb-3"> 
														<label for="idejercicio_FK" class="col-form-label">Ejercicios:</label>
														<select class="form-select" id="idejercicio_FK" name="idejercicio_FK">
															<option value="">Seleccione un ejercicio</option>
															<?php while ($ejercicio = $ejercicios->fetch_assoc()): ?>
																<option value="<?= (int) $ejercicio['idejercicio'] ?>"><?= e($ejercicio['nombre_ejercicio']) ?></option>
															<?php endwhile; ?>
														</select>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
													<button type="button" class="btn btn-primary" id="btnGuardarRutina">Guardar cambios</button>
												</div>
											</div>
										</div>
									</div>
									<div class="modal fade" id="modalAsiRutinas" tabindex="-1" aria-labelledby="modalRutinasLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="modalRutinasLabel">Asignación de Rutinas</h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
												</div>
												<div class="modal-body">
													<div class="mb-3"> 
														<label for="recipient-name" class="col-form-label">Usuario a asignar:</label>
														<input type="text" id="recipient-name" name="recipient-name" class="form-control" style="cursor:pointer;" >
													</div>
													<div class="mb-3"> 
														<label for="recipient-name" class="col-form-label">Rutina a asignar:</label>
														<input type="text" id="recipient-name" name="recipient-name" class="form-control" style="cursor:pointer;" >
													</div>
													<div class="mb-3"> 
														<label for="recipient-name" class="col-form-label">Instructor:</label>
														<input type="text" id="recipient-name" name="recipient-name" class="form-control" style="cursor:pointer;" >
													</div>
													<div class="mb-3"> 
														<label for="recipient-name" class="col-form-label">Fecha:</label>
														<input type="date" id="recipient-name" name="recipient-name" class="form-control" style="cursor:pointer;" >
													</div>
													<div class="mb-3"> 
														<label for="recipient-name" class="col-form-label">Fecha Final:</label>
														<input type="date" id="recipient-name" name="recipient-name" class="form-control" style="cursor:pointer;" >
													</div>
													<div class="mb-3"> 
														<label for="recipient-name" class="col-form-label">Estado rutina:</label>
														<select class="form-select" id="recipient-name" name="recipient-name" style="cursor:pointer;" >
															<option value="">Seleccione un estado</option>
															<option value="1">Asignada</option>
															<option value="2">En progreso</option>
															<option value="3">Completada</option>
															<option value="4">Pausada</option>
															<option value="5">Cancelada</option>
														</select>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
													<button type="button" class="btn btn-primary">Guardar cambios</button>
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
		<script src="../js/rutinas.js?v=<?= filemtime(__DIR__ . '/../js/rutinas.js') ?>" defer></script>
	</body>
</html>


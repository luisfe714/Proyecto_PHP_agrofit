<?php require_once '../include/antiIntruccion_and_Testin.php'; ?>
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
				<h1 class="h3">FORMULARIO DE INVENTARIO</h1>
				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtRutina" class="form-label">Nombre de la maquina</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtRutina" name="txtRutina"
									   placeholder="Escriba el nombre de la rutina" onkeydown="event.stopPropagation()">
							</div>
							<div class="col-md-4 d-grid gap-2">
									<!--inicio de botones-->
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMaquinas">
									Nueva maquina
								</button>
								<button type="button" class="btn btn-primary">
									Buscar
								</button>
								<!--cierre de botones-->
									<div class="modal fade" id="modalMaquinas" tabindex="-1" aria-labelledby="modalMaquinasLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="modalMaquinasLabel">Modal de Maquinas</h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
												</div>
												<div class="modal-body">
													<div class="mb-3"> 
														<label for="nombre_maquina" class="col-form-label">Nombre de la máquina:</label>
														<input type="text" id="nombre_maquina" name="nombre_maquina" class="form-control" maxlength="150" required>
													</div>
													<div class="mb-3"> 
														<label for="descripcion_maquina" class="col-form-label">Descripción:</label>
														<input type="text" id="descripcion_maquina" name="descripcion_maquina" class="form-control" maxlength="150">
													</div>
													<div class="mb-3"> 
														<label for="estado_maquina" class="col-form-label">Estado:</label>
														<select class="form-select" id="estado_maquina" name="estado_maquina" required>
															<option value="">Seleccione un estado</option>
															<option value="Disponible">Disponible</option>
															<option value="En mantenimiento">En mantenimiento</option>
															<option value="Fuera de servicio">Fuera de servicio</option>
														</select>													
													</div>
													<div class="mb-3"> 
														<label for="idespacio_FK" class="col-form-label">Espacio:</label>
														<select class="form-select" id="idespacio_FK" name="idespacio_FK" required>
															<option value="">Seleccione un espacio</option>
															<option value="1">Espacio Pecho</option>
															<option value="2">Espacio Piernas</option>
															<option value="3">Espacio Abdomen</option>
															<option value="4">Espacio Brazos</option>
															<option value="5">Espacio Funcional</option>
														</select>													
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
													<button type="button" class="btn btn-primary" id="btnGuardarMaquina">Guardar cambios</button>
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
		<script src="../js/inventario.js?v=<?= filemtime(__DIR__ . '/../js/inventario.js') ?>" defer></script>
	</body>
</html>
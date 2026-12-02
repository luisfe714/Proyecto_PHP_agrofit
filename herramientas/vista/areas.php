<?php
require_once '../include/antiIntruccion_and_Testin.php';
require_once '../include/conex.php';
$centros = $conexion->query('SELECT idCentro, nombreCentro FROM centros ORDER BY nombreCentro');
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<title>GYM-Sena</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   		<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
		<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
		<?php require_once 'head.php'; ?> 	
		
		
	</head>
	<body class="bg-light" oncontextmenu="return false" onkeydown="return false">		
		<?php require_once 'hederMenu.php'; ?> 
		<!-- ================= INICIO CONTENIDO DE CADA PAGINA ================= -->
			<main class="col p-4 min-vh-100">
				<h1 class="h3">FORMULARIO DE INGRESO AREAS </h1>
				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtRutina" class="form-label">Nombre del área</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtRutina" name="txtRutina"
									   placeholder="Escriba el nombre del área" onkeydown="event.stopPropagation()">
							</div>
							<div class="col-md-4 d-grid gap-2">
									<!--inicio de botones-->
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAreas">
									Nueva área
								</button>
								<button type="button" class="btn btn-primary">
									Buscar
								</button>
								<!--cierre de botones-->
									<div class="modal fade" id="modalAreas" tabindex="-1" aria-labelledby="modalAreasLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="modalAreasLabel">Modal de Áreas</h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
												</div>
												<div class="modal-body">
													<div class="mb-3"> 
														<label for="nombreAreaIngreso" class="col-form-label">Nombre del área:</label>
														<input type="text" id="nombreAreaIngreso" name="nombreAreaIngreso" class="form-control" maxlength="300" required>
													</div>
													<div class="mb-3"> 
														<label for="idCentro_FK" class="col-form-label">Centro de Formación:</label>
														<select class="form-select" id="idCentro_FK" name="idCentro_FK" required>
															<option value="">Seleccione un centro de Formación</option>
															<?php while ($centro = $centros->fetch_assoc()): ?>
																<option value="<?= (int) $centro['idCentro'] ?>"><?= e($centro['nombreCentro']) ?></option>
															<?php endwhile; ?>
														</select>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
													<button type="button" class="btn btn-primary" id="btnGuardarArea">Guardar cambios</button>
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
		<!-- Bootstrap JS -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
		<!-- Librería de alertas SweetAlert2 -->
		<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		
		<script type="text/javascript" src="../js/areas.js?v=<?= filemtime(__DIR__ . '/../js/areas.js') ?>" defer></script>
		<script type="text/javascript" src="../../js/logout.js" defer></script>
		<script type="text/javascript" src="../../js/reveal.js" defer></script>
	</body>
</html>
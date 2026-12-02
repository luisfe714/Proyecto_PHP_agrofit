<?php
require_once '../include/antiIntruccion_and_Testin.php';
require_once '../include/conex.php';
$centros = $conexion->query(
	'SELECT idCentro, nombreCentro FROM centros ORDER BY nombreCentro'
);
$roles = $conexion->query(
	'SELECT idRol, nombreRol, idCentro_FK AS idCentro FROM rol ORDER BY nombreRol'
);
$cargos = $conexion->query(
	'SELECT idCargo, nombreCargo, idCentro_Fk AS idCentro FROM cargos ORDER BY nombreCargo'
);
$areas = $conexion->query(
	'SELECT idArea, nombreArea, idCentro_FK AS idCentro FROM area ORDER BY nombreArea'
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
				<h1 class="h3">FORMULARIO DE INGRESO USUARIOS</h1>
				<div class="card shadow-sm mt-4">
					<div class="card-body">
						<div class="row g-2 align-items-end">
							<div class="col-md-8">
								<label for="txtRutina" class="form-label">Nombre del Usuario</label>
								<!-- stopPropagation permite escribir aunque el body tenga onkeydown="return false" -->
								<input type="text" class="form-control" id="txtRutina" name="txtRutina"
									   placeholder="Escriba el nombre del usuario" onkeydown="event.stopPropagation()">
							</div>
							<div class="col-md-4 d-grid gap-2">
									<!--inicio de botones-->
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuarios">
									Nuevo Usuario
								</button>
								<button type="button" class="btn btn-primary">
									Buscar
								</button>
								<!--cierre de botones-->
									<div class="modal fade" id="modalUsuarios" tabindex="-1" aria-labelledby="modalUsuariosLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="modalUsuariosLabel">Modal de Usuarios</h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
												</div>
												<div class="modal-body">
													<div class="mb-3"> 
														<label for="fechaRegistroUsuario" class="col-form-label">Fecha de registro:</label>
														<input type="date" id="fechaRegistroUsuario" name="fechaRegistroUsuario" class="form-control" value="<?= e(date('Y-m-d')) ?>" required>
													</div>
													<div class="mb-3"> 
														<label for="numeroIdentificacionUsuario" class="col-form-label">Número de identificación:</label>
														<input type="text" id="numeroIdentificacionUsuario" name="numeroIdentificacionUsuario" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="nombresUsuario" class="col-form-label">Nombres:</label>
														<input type="text" id="nombresUsuario" name="nombresUsuario" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="apellidosUsuario" class="col-form-label">Apellidos:</label>
														<input type="text" id="apellidosUsuario" name="apellidosUsuario" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="correoInstitucionalUsuario" class="col-form-label">Correo institucional:</label>
														<input type="email" id="correoInstitucionalUsuario" name="correoInstitucionalUsuario" class="form-control" maxlength="50" required>
													</div>
													<div class="mb-3"> 
														<label for="estadoUsuario" class="col-form-label">Estado:</label>
														<select class="form-select" id="estadoUsuario" name="estadoUsuario" required>
															<option value="">Seleccione un estado</option>
															<option value="Activo">Activo</option>
															<option value="Inactivo">Inactivo</option>
														</select>
													</div>
													<div class="mb-3"> 
														<label for="idCentroF_fk" class="col-form-label">Centro:</label>
														<select class="form-select" id="idCentroF_fk" name="idCentroF_fk" required>
															<option value="">Seleccione un centro</option>
															<?php while ($centro = $centros->fetch_assoc()): ?>
																<option value="<?= (int) $centro['idCentro'] ?>"><?= e($centro['nombreCentro']) ?></option>
															<?php endwhile; ?>
														</select>
													</div>
													<div class="mb-3"> 
														<label for="idRol" class="col-form-label">Rol:</label>
														<select class="form-select" id="idRol" name="idRol" required>
															<option value="">Seleccione un rol</option>
															<?php while ($rol = $roles->fetch_assoc()): ?>
																<option value="<?= (int) $rol['idRol'] ?>" data-centro="<?= (int) $rol['idCentro'] ?>"><?= e($rol['nombreRol']) ?></option>
															<?php endwhile; ?>
														</select>
														<div class="form-text" id="mensajeRolesCentro">Seleccione un centro para ver sus roles.</div>
													</div>
													<div class="mb-3"> 
														<label for="idCargo" class="col-form-label">Cargo (opcional):</label>
														<select class="form-select" id="idCargo" name="idCargo">
															<option value="">Sin cargo</option>
															<?php while ($cargo = $cargos->fetch_assoc()): ?>
																<option value="<?= (int) $cargo['idCargo'] ?>" data-centro="<?= (int) $cargo['idCentro'] ?>"><?= e($cargo['nombreCargo']) ?></option>
															<?php endwhile; ?>
														</select>
														<div class="form-text" id="mensajeCargosCentro">Seleccione un centro para ver sus cargos.</div>
													</div>
													<div class="mb-3"> 
														<label for="idArea_FK" class="col-form-label">Área (opcional):</label>
														<select class="form-select" id="idArea_FK" name="idArea_FK">
															<option value="">Sin área</option>
															<?php while ($area = $areas->fetch_assoc()): ?>
																<option value="<?= (int) $area['idArea'] ?>" data-centro="<?= (int) $area['idCentro'] ?>"><?= e($area['nombreArea']) ?></option>
															<?php endwhile; ?>
														</select>
														<div class="form-text" id="mensajeAreaCentro">Seleccione un centro para ver sus áreas.</div>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
													<button type="button" class="btn btn-primary" id="btnGuardarUsuario">Guardar cambios</button>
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
		<script src="../js/usuarios.js?v=<?= filemtime(__DIR__ . '/../js/usuarios.js') ?>" defer></script>
	</body>
</html>
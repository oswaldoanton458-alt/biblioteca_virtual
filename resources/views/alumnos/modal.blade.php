<div class="modal fade" id="modalAlumno" tabindex="-1" aria-labelledby="modalAlumnoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAlumnoLabel">
                    <i class="bi bi-person-plus"></i>
                    <span id="tituloModal">Nuevo Alumno</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formAlumno">
                    <input type="hidden" id="alumnoId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombres" class="form-label fw-bold">Nombres <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombres" placeholder="Ingrese nombres" required>
                            <div class="invalid-feedback" id="error_nombres"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="apellidos" class="form-label fw-bold">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="apellidos" placeholder="Ingrese apellidos" required>
                            <div class="invalid-feedback" id="error_apellidos"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="dni" class="form-label fw-bold">DNI <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="dni" placeholder="Ingrese DNI" maxlength="15" required>
                            <div class="invalid-feedback" id="error_dni"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="correo" class="form-label fw-bold">Correo</label>
                            <input type="email" class="form-control" id="correo" placeholder="ejemplo@correo.com">
                            <div class="invalid-feedback" id="error_correo"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="fecha_nacimiento" class="form-label fw-bold">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento">
                            <div class="invalid-feedback" id="error_fecha_nacimiento"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label fw-bold">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" placeholder="Ingrese teléfono" maxlength="20">
                            <div class="invalid-feedback" id="error_telefono"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancelar
                </button>
                <button type="button" class="btn btn-primary" onclick="guardarAlumno()">
                    <i class="bi bi-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

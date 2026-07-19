<div class="modal fade" id="modalProfesor" tabindex="-1" aria-labelledby="modalProfesorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalProfesorLabel">
                    <i class="bi bi-person-plus"></i>
                    <span id="tituloModalProfesor">Nuevo Profesor</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formProfesor">
                    <input type="hidden" id="profesorId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="prof_nombres" class="form-label fw-bold">Nombres <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prof_nombres" placeholder="Ingrese nombres" required>
                            <div class="invalid-feedback" id="error_prof_nombres"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="prof_apellidos" class="form-label fw-bold">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prof_apellidos" placeholder="Ingrese apellidos" required>
                            <div class="invalid-feedback" id="error_prof_apellidos"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="especialidad" class="form-label fw-bold">Especialidad <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="especialidad" placeholder="Ingrese especialidad" required>
                            <div class="invalid-feedback" id="error_especialidad"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="prof_correo" class="form-label fw-bold">Correo</label>
                            <input type="email" class="form-control" id="prof_correo" placeholder="ejemplo@correo.com">
                            <div class="invalid-feedback" id="error_prof_correo"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="prof_telefono" class="form-label fw-bold">Teléfono</label>
                            <input type="text" class="form-control" id="prof_telefono" placeholder="Ingrese teléfono" maxlength="20">
                            <div class="invalid-feedback" id="error_prof_telefono"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancelar
                </button>
                <button type="button" class="btn btn-success" onclick="guardarProfesor()">
                    <i class="bi bi-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

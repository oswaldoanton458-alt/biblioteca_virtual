<div class="modal fade" id="modalMatricula" tabindex="-1" aria-labelledby="modalMatriculaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalMatriculaLabel">
                    <i class="bi bi-clipboard-plus"></i>
                    <span id="tituloModalMatricula">Nueva Matrícula</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formMatricula">
                    <input type="hidden" id="matriculaId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="alumno_id" class="form-label fw-bold">Alumno <span class="text-danger">*</span></label>
                            <select class="form-select" id="alumno_id" required>
                                <option value="">Seleccione un alumno</option>
                            </select>
                            <div class="invalid-feedback" id="error_alumno_id"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="curso_id" class="form-label fw-bold">Curso <span class="text-danger">*</span></label>
                            <select class="form-select" id="curso_id" required>
                                <option value="">Seleccione un curso</option>
                            </select>
                            <div class="invalid-feedback" id="error_curso_id"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="fecha_matricula" class="form-label fw-bold">Fecha de Matrícula <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="fecha_matricula" required>
                            <div class="invalid-feedback" id="error_fecha_matricula"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancelar
                </button>
                <button type="button" class="btn btn-info text-white" onclick="guardarMatricula()">
                    <i class="bi bi-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

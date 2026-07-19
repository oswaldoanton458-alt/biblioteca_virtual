<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modalCursoLabel">
                    <i class="bi bi-journal-plus"></i>
                    <span id="tituloModalCurso">Nuevo Curso</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso">
                    <input type="hidden" id="cursoId">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="nombre_curso" class="form-label fw-bold">Nombre del Curso <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombre_curso" placeholder="Ingrese el nombre del curso" required>
                            <div class="invalid-feedback" id="error_nombre_curso"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="creditos" class="form-label fw-bold">Créditos <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="creditos" placeholder="Ej: 4" min="1" max="10" required>
                            <div class="invalid-feedback" id="error_creditos"></div>
                        </div>
                        <div class="col-12">
                            <label for="descripcion" class="form-label fw-bold">Descripción</label>
                            <textarea class="form-control" id="descripcion" rows="3" placeholder="Descripción del curso"></textarea>
                            <div class="invalid-feedback" id="error_descripcion"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancelar
                </button>
                <button type="button" class="btn btn-warning" onclick="guardarCurso()">
                    <i class="bi bi-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

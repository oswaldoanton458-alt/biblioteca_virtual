<div class="card">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-table"></i> Lista de Cursos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="tablaCursos">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre del Curso</th>
                        <th>Descripción</th>
                        <th>Créditos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTablaCursos">
                    {{-- Los datos se cargan via AJAX --}}
                </tbody>
            </table>
        </div>
    </div>
</div>

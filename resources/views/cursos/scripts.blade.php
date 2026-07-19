<script>
const urlCursos = '{{ url("/api/cursos") }}';

$(document).ready(function() {
    cargarCursos();
});

function cargarCursos() {
    $.ajax({
        url: urlCursos,
        method: 'GET',
        success: function(data) {
            let filas = '';
            if (data.length === 0) {
                filas = '<tr><td colspan="5" class="text-center text-muted">No hay cursos registrados</td></tr>';
            } else {
                data.forEach(function(curso, index) {
                    filas += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${curso.nombre_curso}</td>
                            <td>${curso.descripcion ?? '-'}</td>
                            <td><span class="badge bg-warning text-dark">${curso.creditos} créditos</span></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editarCurso(${curso.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="eliminarCurso(${curso.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }
            $('#cuerpoTablaCursos').html(filas);
        },
        error: function() {
            Swal.fire('Error', 'No se pudieron cargar los cursos', 'error');
        }
    });
}

function limpiarModalCurso() {
    $('#cursoId').val('');
    $('#tituloModalCurso').text('Nuevo Curso');
    $('#formCurso')[0].reset();
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
}

function editarCurso(id) {
    $.ajax({
        url: urlCursos + '/' + id,
        method: 'GET',
        success: function(respuesta) {
            const curso = respuesta.data;
            limpiarModalCurso();
            $('#cursoId').val(curso.id);
            $('#tituloModalCurso').text('Editar Curso');
            $('#nombre_curso').val(curso.nombre_curso);
            $('#creditos').val(curso.creditos);
            $('#descripcion').val(curso.descripcion);
            $('#modalCurso').modal('show');
        },
        error: function() {
            Swal.fire('Error', 'No se pudo obtener el curso', 'error');
        }
    });
}

function guardarCurso() {
    const id = $('#cursoId').val();
    const datos = {
        nombre_curso: $('#nombre_curso').val(),
        creditos: $('#creditos').val(),
        descripcion: $('#descripcion').val(),
    };

    const metodo = id ? 'PUT' : 'POST';
    const url = id ? urlCursos + '/' + id : urlCursos;

    $.ajax({
        url: url,
        method: metodo,
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: JSON.stringify(datos),
        success: function() {
            $('#modalCurso').modal('hide');
            cargarCursos();
            mostrarAlertaCurso(id ? 'Curso actualizado correctamente' : 'Curso registrado correctamente');
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errores = xhr.responseJSON.errors;
                $('.form-control').removeClass('is-invalid');
                if (errores.nombre_curso) { $('#nombre_curso').addClass('is-invalid'); $('#error_nombre_curso').text(errores.nombre_curso[0]); }
                if (errores.creditos) { $('#creditos').addClass('is-invalid'); $('#error_creditos').text(errores.creditos[0]); }
                if (errores.descripcion) { $('#descripcion').addClass('is-invalid'); $('#error_descripcion').text(errores.descripcion[0]); }
            } else {
                Swal.fire('Error', 'No se pudo guardar el curso', 'error');
            }
        }
    });
}

function eliminarCurso(id) {
    Swal.fire({
        title: '¿Estás seguro(a)?',
        text: '¡No podrás revertir esto!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: urlCursos + '/' + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    cargarCursos();
                    mostrarAlertaCurso('Curso eliminado correctamente', 'danger');
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo eliminar el curso', 'error');
                }
            });
        }
    });
}

function mostrarAlertaCurso(mensaje, tipo = 'success') {
    const alerta = `
        <div class="alert alert-${tipo} alert-dismissible fade show position-fixed"
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
    $('body').append(alerta);
    setTimeout(function() { $('.alert').fadeOut('slow', function() { $(this).remove(); }); }, 3000);
}
</script>
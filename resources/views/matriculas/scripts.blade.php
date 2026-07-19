<script>
const urlMatriculas = '{{ url("/api/matriculas") }}';
const urlAlumnosM = '{{ url("/api/alumnos") }}';
const urlCursosM = '{{ url("/api/cursos") }}';

$(document).ready(function() {
    cargarMatriculas();
    cargarSelectAlumnos();
    cargarSelectCursos();
});

function cargarMatriculas() {
    $.ajax({
        url: urlMatriculas,
        method: 'GET',
        success: function(data) {
            let filas = '';
            if (data.length === 0) {
                filas = '<tr><td colspan="5" class="text-center text-muted">No hay matrículas registradas</td></tr>';
            } else {
                data.forEach(function(matricula, index) {
                    const alumno = matricula.alumno ? matricula.alumno.nombres + ' ' + matricula.alumno.apellidos : 'ID: ' + matricula.alumno_id;
                    const curso = matricula.curso ? matricula.curso.nombre_curso : 'ID: ' + matricula.curso_id;
                    const fecha = matricula.fecha_matricula ? matricula.fecha_matricula.substring(0, 10) : '-';
                    filas += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${alumno}</td>
                            <td>${curso}</td>
                            <td>${fecha}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editarMatricula(${matricula.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="eliminarMatricula(${matricula.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }
            $('#cuerpoTablaMatriculas').html(filas);
        },
        error: function() {
            alert('Error al cargar las matrículas');
        }
    });
}

function cargarSelectAlumnos() {
    $.ajax({
        url: urlAlumnosM,
        method: 'GET',
        success: function(data) {
            let opciones = '<option value="">Seleccione un alumno</option>';
            data.forEach(function(alumno) {
                opciones += `<option value="${alumno.id}">${alumno.nombres} ${alumno.apellidos}</option>`;
            });
            $('#alumno_id').html(opciones);
        }
    });
}

function cargarSelectCursos() {
    $.ajax({
        url: urlCursosM,
        method: 'GET',
        success: function(data) {
            let opciones = '<option value="">Seleccione un curso</option>';
            data.forEach(function(curso) {
                opciones += `<option value="${curso.id}">${curso.nombre_curso}</option>`;
            });
            $('#curso_id').html(opciones);
        }
    });
}

function limpiarModalMatricula() {
    $('#matriculaId').val('');
    $('#tituloModalMatricula').text('Nueva Matrícula');
    $('#formMatricula')[0].reset();
    $('#alumno_id').val('');
    $('#curso_id').val('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.invalid-feedback').text('');
}

function editarMatricula(id) {
    $.ajax({
        url: urlMatriculas + '/' + id,
        method: 'GET',
        success: function(matricula) {
            limpiarModalMatricula();
            $('#matriculaId').val(matricula.id);
            $('#tituloModalMatricula').text('Editar Matrícula');
            $('#alumno_id').val(matricula.alumno_id);
            $('#curso_id').val(matricula.curso_id);
            $('#fecha_matricula').val(matricula.fecha_matricula ? matricula.fecha_matricula.substring(0, 10) : '');
            $('#modalMatricula').modal('show');
        },
        error: function() {
            alert('Error al obtener la matrícula');
        }
    });
}

function guardarMatricula() {
    const id = $('#matriculaId').val();
    const datos = {
        alumno_id: $('#alumno_id').val(),
        curso_id: $('#curso_id').val(),
        fecha_matricula: $('#fecha_matricula').val(),
    };

    const metodo = id ? 'PUT' : 'POST';
    const url = id ? urlMatriculas + '/' + id : urlMatriculas;

    $.ajax({
        url: url,
        method: metodo,
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: JSON.stringify(datos),
        success: function() {
            $('#modalMatricula').modal('hide');
            cargarMatriculas();
            mostrarAlertaMatricula(id ? 'Matrícula actualizada correctamente' : 'Matrícula registrada correctamente');
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errores = xhr.responseJSON.errors;
                $('.form-control, .form-select').removeClass('is-invalid');
                if (errores.alumno_id) { $('#alumno_id').addClass('is-invalid'); $('#error_alumno_id').text(errores.alumno_id[0]); }
                if (errores.curso_id) { $('#curso_id').addClass('is-invalid'); $('#error_curso_id').text(errores.curso_id[0]); }
                if (errores.fecha_matricula) { $('#fecha_matricula').addClass('is-invalid'); $('#error_fecha_matricula').text(errores.fecha_matricula[0]); }
            } else {
                alert('Error al guardar la matrícula');
            }
        }
    });
}

function eliminarMatricula(id) {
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
                url: urlMatriculas + '/' + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    cargarMatriculas();
                    mostrarAlertaMatricula('Matrícula eliminada correctamente', 'danger');
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo eliminar la matrícula', 'error');
                }
            });
        }
    });
}

function mostrarAlertaMatricula(mensaje, tipo = 'success') {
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

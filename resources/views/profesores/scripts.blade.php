<script>
const urlProfesores = '{{ url("/api/profesores") }}';

$(document).ready(function() {
    cargarProfesores();
});

function cargarProfesores() {
    $.ajax({
        url: urlProfesores,
        method: 'GET',
        success: function(data) {
            let filas = '';
            if (data.length === 0) {
                filas = '<tr><td colspan="7" class="text-center text-muted">No hay profesores registrados</td></tr>';
            } else {
                data.forEach(function(profesor, index) {
                    filas += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${profesor.nombres}</td>
                            <td>${profesor.apellidos}</td>
                            <td>${profesor.especialidad ?? '-'}</td>
                            <td>${profesor.correo ?? '-'}</td>
                            <td>${profesor.telefono ?? '-'}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editarProfesor(${profesor.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="eliminarProfesor(${profesor.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }
            $('#cuerpoTablaProfesores').html(filas);
        },
        error: function() {
            alert('Error al cargar los profesores');
        }
    });
}

function limpiarModalProfesor() {
    $('#profesorId').val('');
    $('#tituloModalProfesor').text('Nuevo Profesor');
    $('#formProfesor')[0].reset();
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
}

function editarProfesor(id) {
    $.ajax({
        url: urlProfesores + '/' + id,
        method: 'GET',
        success: function(profesor) {
            limpiarModalProfesor();
            $('#profesorId').val(profesor.id);
            $('#tituloModalProfesor').text('Editar Profesor');
            $('#prof_nombres').val(profesor.nombres);
            $('#prof_apellidos').val(profesor.apellidos);
            $('#especialidad').val(profesor.especialidad);
            $('#prof_correo').val(profesor.correo);
            $('#prof_telefono').val(profesor.telefono);
            $('#modalProfesor').modal('show');
        },
        error: function() {
            alert('Error al obtener el profesor');
        }
    });
}

function guardarProfesor() {
    const id = $('#profesorId').val();
    const datos = {
        nombres: $('#prof_nombres').val(),
        apellidos: $('#prof_apellidos').val(),
        especialidad: $('#especialidad').val(),
        correo: $('#prof_correo').val(),
        telefono: $('#prof_telefono').val(),
    };

    const metodo = id ? 'PUT' : 'POST';
    const url = id ? urlProfesores + '/' + id : urlProfesores;

    $.ajax({
        url: url,
        method: metodo,
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: JSON.stringify(datos),
        success: function() {
            $('#modalProfesor').modal('hide');
            cargarProfesores();
            mostrarAlertaProfesor(id ? 'Profesor actualizado correctamente' : 'Profesor registrado correctamente');
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errores = xhr.responseJSON.errors;
                $('.form-control').removeClass('is-invalid');
                if (errores.nombres) { $('#prof_nombres').addClass('is-invalid'); $('#error_prof_nombres').text(errores.nombres[0]); }
                if (errores.apellidos) { $('#prof_apellidos').addClass('is-invalid'); $('#error_prof_apellidos').text(errores.apellidos[0]); }
                if (errores.especialidad) { $('#especialidad').addClass('is-invalid'); $('#error_especialidad').text(errores.especialidad[0]); }
                if (errores.correo) { $('#prof_correo').addClass('is-invalid'); $('#error_prof_correo').text(errores.correo[0]); }
                if (errores.telefono) { $('#prof_telefono').addClass('is-invalid'); $('#error_prof_telefono').text(errores.telefono[0]); }
            } else {
                alert('Error al guardar el profesor');
            }
        }
    });
}

function eliminarProfesor(id) {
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
                url: urlProfesores + '/' + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    cargarProfesores();
                    mostrarAlertaProfesor('Profesor eliminado correctamente', 'danger');
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo eliminar el profesor', 'error');
                }
            });
        }
    });
}


function mostrarAlertaProfesor(mensaje, tipo = 'success') {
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

<script>
const urlAlumnos = '{{ url("/api/alumnos") }}';

// Cargar alumnos al iniciar la página
$(document).ready(function() {
    cargarAlumnos();
});

// Cargar todos los alumnos desde la API
function cargarAlumnos() {
    $.ajax({
        url: urlAlumnos,
        method: 'GET',
        success: function(data) {
            let filas = '';
            if (data.length === 0) {
                filas = '<tr><td colspan="7" class="text-center text-muted">No hay alumnos registrados</td></tr>';
            } else {
                data.forEach(function(alumno, index) {
                    filas += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${alumno.nombres}</td>
                            <td>${alumno.apellidos}</td>
                            <td>${alumno.dni ?? '-'}</td>
                            <td>${alumno.correo ?? '-'}</td>
                            <td>${alumno.telefono ?? '-'}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editarAlumno(${alumno.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="eliminarAlumno(${alumno.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }
            $('#cuerpoTablaAlumnos').html(filas);
        },
        error: function() {
            alert('Error al cargar los alumnos');
        }
    });
}

// Limpiar el modal para crear un nuevo alumno
function limpiarModal() {
    $('#alumnoId').val('');
    $('#tituloModal').text('Nuevo Alumno');
    $('#formAlumno')[0].reset();
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
}

// Cargar datos del alumno en el modal para editar
function editarAlumno(id) {
    $.ajax({
        url: urlAlumnos + '/' + id,
        method: 'GET',
        success: function(alumno) {
            limpiarModal();
            $('#alumnoId').val(alumno.id);
            $('#tituloModal').text('Editar Alumno');
            $('#nombres').val(alumno.nombres);
            $('#apellidos').val(alumno.apellidos);
            $('#dni').val(alumno.dni);
            $('#correo').val(alumno.correo);
            $('#fecha_nacimiento').val(alumno.fecha_nacimiento ? alumno.fecha_nacimiento.substring(0, 10) : '');
            $('#telefono').val(alumno.telefono);
            $('#modalAlumno').modal('show');
        },
        error: function() {
            alert('Error al obtener el alumno');
        }
    });
}

// Guardar (crear o actualizar) un alumno
function guardarAlumno() {
    const id = $('#alumnoId').val();
    const datos = {
        nombres: $('#nombres').val(),
        apellidos: $('#apellidos').val(),
        dni: $('#dni').val(),
        correo: $('#correo').val(),
        fecha_nacimiento: $('#fecha_nacimiento').val(),
        telefono: $('#telefono').val(),
    };

    const metodo = id ? 'PUT' : 'POST';
    const url = id ? urlAlumnos + '/' + id : urlAlumnos;

    $.ajax({
        url: url,
        method: metodo,
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: JSON.stringify(datos),
        success: function(respuesta) {
            $('#modalAlumno').modal('hide');
            cargarAlumnos();
            mostrarAlerta(id ? 'Alumno actualizado correctamente' : 'Alumno registrado correctamente');
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errores = xhr.responseJSON.errors;
                $('.form-control').removeClass('is-invalid');
                Object.keys(errores).forEach(function(campo) {
                    $('#' + campo).addClass('is-invalid');
                    $('#error_' + campo).text(errores[campo][0]);
                });
            } else {
                alert('Error al guardar el alumno');
            }
        }
    });
}

// Eliminar un alumno
function eliminarAlumno(id) {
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
                url: urlAlumnos + '/' + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    cargarAlumnos();
                    mostrarAlerta('Alumno eliminado correctamente', 'danger');
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo eliminar el alumno', 'error');
                }
            });
        }
    });
}

// Mostrar alerta temporal
function mostrarAlerta(mensaje, tipo = 'success') {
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

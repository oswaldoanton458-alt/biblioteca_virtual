Biblioteca Virtual

Proyecto Laravel con migraciones, modelos, controladores API, rutas y login/registro en español.

Tablas del proyecto:
- alumnos
- profesores
- cursos
- horarios
- matriculas
- curso_profesor (tabla intermedia entre cursos y profesores)
- notas
- asistencias
- pagos

Relaciones que usé:
- belongsTo: Horarios pertenece a Curso, Matriculas pertenece a Alumno y a Curso, Notas pertenece a Matricula, Asistencias pertenece a Matricula y a Horario, Pagos pertenece a Alumno
- hasMany: Alumno tiene muchas Matriculas y Pagos, Curso tiene muchos Horarios y Matriculas, Matricula tiene muchas Notas y Asistencias, Horario tiene muchas Asistencias
- belongsToMany: Alumno y Curso (a traves de matriculas), Curso y Profesor (a traves de curso_profesor)

Como instalar el proyecto:

1. Clonar el repositorio
git clone https://github.com/oswaldoanton458-alt/biblioteca_virtual.git
cd biblioteca_virtual

2. Instalar dependencias de PHP
composer install

3. Configurar el .env
cp .env.example .env
php artisan key:generate

Despues abrir el .env y poner los datos de la base de datos:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca_virtual
DB_USERNAME=root
DB_PASSWORD=

4. Crear la base de datos en MySQL
CREATE DATABASE biblioteca_virtual;

5. Correr las migraciones
php artisan migrate

6. Revisar que el archivo bootstrap/app.php tenga la ruta de la api, dentro de withRouting():
api: __DIR__.'/../routes/api.php',

7. Instalar dependencias de Node
npm install
npm run dev

8. Instalar el login y registro con Laravel UI
composer require laravel/ui
php artisan ui bootstrap --auth
npm install
npm run dev

9. Correr el proyecto
php artisan serve

10. Probar en el navegador
Login: http://127.0.0.1:8000/login
Registro: http://127.0.0.1:8000/register
Prueba de api: http://127.0.0.1:8000/api/test

Rutas de la api:
/api/alumnos
/api/profesores
/api/cursos
/api/horarios
/api/matriculas
/api/notas
/api/asistencias
/api/pagos

Notas:
- estado en asistencias solo puede ser presente, tardanza o ausente
- estado en pagos solo puede ser pagado o pendiente
- calificacion en notas va de 0 a 20
- la fecha de matricula tiene que ser minimo 7 dias despues de la fecha actual
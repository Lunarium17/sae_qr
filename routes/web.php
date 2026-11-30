<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\MateriaController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\MatriculaController;

use App\Http\Controllers\SesionClaseController;
use App\Http\Controllers\Api\QrController;

use App\Http\Controllers\JustificanteController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\HistorialAlumnoController;
use App\Http\Controllers\PerfilAlumnoController;
use App\Http\Controllers\AdminController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', \App\Http\Middleware\CheckRol::class . ':admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/admin/codigos-docentes', [AdminController::class, 'codigosDocentes'])->name('admin.codigos');
    Route::post('/admin/codigos-docentes', [AdminController::class, 'generarCodigoDocente'])->name('admin.codigos.generar');
    Route::delete('/admin/codigos-docentes/{id}', [AdminController::class, 'eliminarCodigoDocente'])->name('admin.codigos.eliminar');

    Route::get('/admin/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');
    Route::post('/admin/usuarios', [AdminController::class, 'storeUsuario'])->name('admin.usuarios.store');
    Route::put('/admin/usuarios/{id}', [AdminController::class, 'updateUsuario'])->name('admin.usuarios.update');
    Route::delete('/admin/usuarios/{id}', [AdminController::class, 'destroyUsuario'])->name('admin.usuarios.destroy');

    Route::post('/admin/grupos', [AdminController::class, 'storeGrupo'])->name('admin.grupos.store');
    Route::put('/admin/grupos/{id}', [AdminController::class, 'updateGrupo'])->name('admin.grupos.update');
    Route::delete('/admin/grupos/{id}', [AdminController::class, 'destroyGrupo'])->name('admin.grupos.destroy');

    Route::get('/admin/perfil', [PerfilAlumnoController::class, 'editAdmin'])->name('admin.perfil');
    Route::put('/admin/perfil', [PerfilAlumnoController::class, 'updateAdmin'])->name('admin.perfil.update');
});

Route::middleware(['auth', \App\Http\Middleware\CheckRol::class . ':profesor'])->group(function () {
    Route::get('/profesor/dashboard', function () {
        return view('profesor.dashboard');
    })->name('profesor.dashboard');

    Route::resource('/profesor/materias', MateriaController::class);
    Route::resource('/profesor/grupos', GrupoController::class);
    Route::get('/profesor/alumnos/buscar', [MatriculaController::class, 'buscarAlumnos'])->name('profesor.alumnos.buscar');
    Route::get('/profesor/solicitudes', [MatriculaController::class, 'indexSolicitudes'])->name('profesor.solicitudes');
    Route::post('/profesor/solicitudes/manual', [MatriculaController::class, 'inscribirManual'])->name('profesor.matriculas.manual');
    Route::patch('/profesor/solicitudes/{matricula}', [MatriculaController::class, 'actualizarEstado'])->name('profesor.solicitudes.actualizar');
    Route::delete('/profesor/solicitudes/{matricula}', [MatriculaController::class, 'destroy'])->name('profesor.matriculas.destroy');

    Route::get('/profesor/sesiones', [SesionClaseController::class, 'index'])->name('sesiones.index');
    Route::post('/profesor/sesiones/iniciar', [SesionClaseController::class, 'iniciarSesion'])->name('sesiones.iniciar');
    Route::post('/profesor/sesiones/{sesion}/finalizar', [SesionClaseController::class, 'finalizarSesion'])->name('sesiones.finalizar');
    Route::patch('/profesor/asistencias/{registro}', [SesionClaseController::class, 'cambiarEstadoManual'])->name('asistencias.manual');
    Route::post('/profesor/qr/validar', [QrController::class, 'validarEscaneo'])->middleware('throttle:60,1')->name('qr.validar');

    Route::get('/profesor/justificantes', [JustificanteController::class, 'indexProfesor'])->name('profesor.justificantes');
    Route::patch('/profesor/justificantes/{id}/estado', [JustificanteController::class, 'actualizarEstado'])->name('profesor.justificantes.estado');

    Route::get('/profesor/reportes', [ReporteController::class, 'index'])->name('profesor.reportes');
    Route::get('/profesor/reportes/csv', [ReporteController::class, 'exportarCsv'])->name('profesor.reportes.csv');
    Route::get('/profesor/reportes/pdf', [ReporteController::class, 'exportarPdf'])->name('profesor.reportes.pdf');

    Route::get('/profesor/perfil', [PerfilAlumnoController::class, 'editProfesor'])->name('profesor.perfil');
    Route::put('/profesor/perfil', [PerfilAlumnoController::class, 'updateProfesor'])->name('profesor.perfil.update');
});

Route::middleware(['auth', \App\Http\Middleware\CheckRol::class . ':alumno'])->group(function () {
    Route::get('/alumno/dashboard', function () {
        return view('alumno.dashboard');
    })->name('alumno.dashboard');

    Route::get('/alumno/solicitar-grupo', [MatriculaController::class, 'crearSolicitud'])->name('alumno.solicitar');
    Route::get('/alumno/grupos/{grupo}/materias', [MatriculaController::class, 'materiasPorGrupo'])->name('alumno.grupo.materias');
    Route::post('/alumno/solicitar-grupo', [MatriculaController::class, 'guardarSolicitud'])->name('alumno.solicitar.guardar');

    Route::get('/alumno/qr/generar', [QrController::class, 'generarTokenQR'])->name('qr.generar');
    Route::get('/alumno/qr/estado', [QrController::class, 'verificarEscaneoReciente'])->name('qr.estado');

    Route::get('/alumno/justificantes', [JustificanteController::class, 'indexAlumno'])->name('alumno.justificantes');
    Route::post('/alumno/justificantes', [JustificanteController::class, 'store'])->name('alumno.justificantes.store');

    Route::get('/alumno/calendario', [HistorialAlumnoController::class, 'index'])->name('alumno.calendario');

    Route::get('/alumno/perfil', [PerfilAlumnoController::class, 'edit'])->name('alumno.perfil');
    Route::put('/alumno/perfil', [PerfilAlumnoController::class, 'update'])->name('alumno.perfil.update');
});

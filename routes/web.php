<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\TareaController;
// Redirige la raiz a la lista de proyectos
Route::get('/', function () {
 return redirect('/proyectos');
});
// Lista de proyectos
Route::get('/proyectos', [ProyectoController::class, 'index']);
// Detalle de un proyecto (con sus tareas)
Route::get('/proyectos/{id}', [ProyectoController::class, 'show']);
// Lista de tareas
Route::get('/tareas', [TareaController::class, 'index']);
// Detalle de una tarea (con comentarios)
Route::get('/tareas/{id}', [TareaController::class, 'show']);  
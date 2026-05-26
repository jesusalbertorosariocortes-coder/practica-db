<?php
namespace App\Http\Controllers;
use App\Models\Proyecto;
use Illuminate\Http\Request;
class ProyectoController extends Controller
{
 // Muestra la lista de todos los proyectos
 public function index()
 {
 // with('usuario') carga el usuario dueno del proyecto
 // evita el problema N+1 de consultas
 $proyectos = Proyecto::with('usuario')->get();
 // Devuelve la vista 'proyectos/index.blade.php'
 // compact() convierte la variable en un array para la vista
 return view('proyectos.index', compact('proyectos'));
 }
 // Muestra el detalle de un proyecto con sus tareas
 public function show($id)
 {
 // findOrFail: busca por id, si no existe devuelve 404 automaticamente
 $proyecto = Proyecto::with(['tareas.usuario'])->findOrFail($id);
 return view('proyectos.show', compact('proyecto'));
 }
}  
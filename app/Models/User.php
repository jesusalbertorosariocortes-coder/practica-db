<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Usuario extends Model
{
 protected $table = 'usuarios';
 public $timestamps = false;
 // Un usuario tiene muchos proyectos
 public function proyectos()
 {
 return $this->hasMany(Proyecto::class, 'usuario_id');
 }
 // Un usuario tiene muchas tareas asignadas
 public function tareas()
 {
 return $this->hasMany(Tarea::class, 'usuario_id');
 }
}  
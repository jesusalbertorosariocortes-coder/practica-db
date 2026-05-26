@extends('layouts.app')
@section('content')
<h1 class='mb-4'>Todas las Tareas</h1>
<table class='table table-striped table-hover'>
 <thead class='table-dark'>
 <tr>
 <th>Tarea</th>
 <th>Proyecto</th>
 <th>Responsable</th>
 <th>Estado</th>
 <th>Detalle</th>
 </tr>
 </thead>
 <tbody>
 @foreach($tareas as $tarea)
 <tr>
 <td>{{ $tarea->titulo }}</td>
 <td>
 <a href='/proyectos/{{ $tarea->proyecto_id }}'>
 {{ $tarea->proyecto->nombre }}
 </a>
 </td>
 <td>{{ $tarea->usuario->nombre }}</td>
 <td>
 @php
 $colores = [
 'completada' => 'success',
'en_progreso' => 'warning',
'pendiente' => 'secondary',
 ];
 @endphp
 <span class='badge bg-{{ $colores[$tarea->estado] ?? "secondary" }}'>
 {{ $tarea->estado }}
 </span>
 </td>
 <td>
 <a href='/tareas/{{ $tarea->id }}'
 class='btn btn-sm btn-outline-info'>Ver</a>
 </td>
 </tr>
 @endforeach
 </tbody>
</table>
@endsection  
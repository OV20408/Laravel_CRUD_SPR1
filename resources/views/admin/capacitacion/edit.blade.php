@extends('layouts.admin')
@section('title','Editar capacitación')

@section('content')
<div class="card">
  <div class="card-header"><h3 class="card-title">Editar #{{ $capacitacion->id }}</h3></div>
  <form action="{{ route('admin.capacitaciones.update', $capacitacion) }}" method="POST">
    @csrf @method('PUT')
    <div class="card-body">
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control"
               value="{{ old('nombre',$capacitacion->nombre) }}" required>
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <input type="text" name="descripcion" id="descripcion" class="form-control"
               value="{{ old('descripcion',$capacitacion->descripcion) }}">
        @error('descripcion') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
    <div class="card-footer">
      <a href="{{ route('admin.capacitaciones.index') }}" class="btn btn-secondary">Volver</a>
      <button class="btn btn-primary">Actualizar</button>
    </div>
  </form>
</div>
@endsection


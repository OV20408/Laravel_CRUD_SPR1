@extends('layouts.admin')
@section('title','Editar universidad')

@section('content')
<div class="card">
  <div class="card-header"><h3 class="card-title">Editar #{{ $universidad->id }}</h3></div>
  <form action="{{ route('admin.universidades.update', $universidad) }}" method="POST">
    @csrf @method('PUT')
    <div class="card-body">
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre',$universidad->nombre) }}" required>
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion',$universidad->direccion) }}">
        @error('direccion') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="telefono">Teléfono</label>
        <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono',$universidad->telefono) }}">
        @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
    <div class="card-footer">
      <a href="{{ route('admin.universidades.index') }}" class="btn btn-secondary">Volver</a>
      <button class="btn btn-primary">Actualizar</button>
    </div>
  </form>
</div>
@endsection


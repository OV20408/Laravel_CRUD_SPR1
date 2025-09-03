@extends('layouts.admin')
@section('title','Crear universidad')

@section('content')
<div class="card">
  <div class="card-header"><h3 class="card-title">Nueva universidad</h3></div>
  <form action="{{ route('admin.universidades.store') }}" method="POST">
    @csrf
    <div class="card-body">
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion') }}">
        @error('direccion') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="telefono">Teléfono</label>
        <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono') }}">
        @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
    <div class="card-footer">
      <a href="{{ route('admin.universidades.index') }}" class="btn btn-secondary">Cancelar</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection


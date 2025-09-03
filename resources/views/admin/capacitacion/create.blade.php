@extends('layouts.admin')
@section('title','Crear capacitación')

@section('content')
<div class="card">
  <div class="card-header"><h3 class="card-title">Nueva capacitación</h3></div>
  <form action="{{ route('admin.capacitaciones.store') }}" method="POST">
    @csrf
    <div class="card-body">
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ old('descripcion') }}">
        @error('descripcion') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
    <div class="card-footer">
      <a href="{{ route('admin.capacitaciones.index') }}" class="btn btn-secondary">Cancelar</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection


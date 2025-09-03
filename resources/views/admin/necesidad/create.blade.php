@extends('layouts.admin')
@section('title','Crear necesidad')

@section('content')
<div class="card">
  <div class="card-header"><h3 class="card-title">Nueva necesidad</h3></div>
  <form action="{{ route('admin.necesidades.store') }}" method="POST">
    @csrf
    <div class="card-body">
      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ old('descripcion') }}" required>
        @error('descripcion') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="tipo">Tipo</label>
        <input type="text" name="tipo" id="tipo" class="form-control" value="{{ old('tipo') }}" required>
        @error('tipo') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
    <div class="card-footer">
      <a href="{{ route('admin.necesidades.index') }}" class="btn btn-secondary">Cancelar</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection


@extends('layouts.admin')
@section('title','Editar necesidad')

@section('content')
<div class="card">
  <div class="card-header"><h3 class="card-title">Editar #{{ $necesidad->id }}</h3></div>
  <form action="{{ route('admin.necesidades.update', $necesidad) }}" method="POST">
    @csrf @method('PUT')
    <div class="card-body">
      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <input type="text" name="descripcion" id="descripcion" class="form-control"
               value="{{ old('descripcion',$necesidad->descripcion) }}" required>
        @error('descripcion') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="tipo">Tipo</label>
        <input type="text" name="tipo" id="tipo" class="form-control"
               value="{{ old('tipo',$necesidad->tipo) }}" required>
        @error('tipo') <small class="text-danger">{{ $message }}</small> @enderror
      </div>
    </div>
    <div class="card-footer">
      <a href="{{ route('admin.necesidades.index') }}" class="btn btn-secondary">Volver</a>
      <button class="btn btn-primary">Actualizar</button>
    </div>
  </form>
</div>
@endsection


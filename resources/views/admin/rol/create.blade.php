@extends('layouts.admin')
@section('title','Crear rol')

@section('content')
  <div class="card">
    <div class="card-header"><h3 class="card-title">Nuevo rol</h3></div>
    <form action="{{ route('admin.roles.store') }}" method="POST">
      @csrf
      <div class="card-body">
        <div class="form-group">
          <label for="nombre">Nombre</label>
          <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
          @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
      </div>
      <div class="card-footer">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </div>
@endsection


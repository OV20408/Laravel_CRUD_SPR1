@extends('layouts.admin')
@section('title','Editar rol')

@section('content')
  <div class="card">
    <div class="card-header"><h3 class="card-title">Editar rol #{{ $rol->id }}</h3></div>
    <form action="{{ route('admin.roles.update',$rol) }}" method="POST">
      @csrf @method('PUT')
      <div class="card-body">
        <div class="form-group">
          <label for="nombre">Nombre</label>
          <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre',$rol->nombre) }}" required>
          @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
      </div>
      <div class="card-footer">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Volver</a>
        <button class="btn btn-primary">Actualizar</button>
      </div>
    </form>
  </div>
@endsection



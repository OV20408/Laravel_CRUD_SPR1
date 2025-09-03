@extends('layouts.admin')
@section('title','Universidades')

@section('content')
@if(session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif

<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h3 class="card-title mb-0">Listado de universidades</h3>
    <a href="{{ route('admin.universidades.create') }}" class="btn btn-primary btn-sm">
      <i class="fas fa-plus"></i> Nueva
    </a>
  </div>

  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead>
      <tr>
        <th style="width:80px">ID</th>
        <th>Nombre</th>
        <th>Dirección</th>
        <th>Teléfono</th>
        <th style="width:160px">Acciones</th>
      </tr>
      </thead>
      <tbody>
      @forelse($universidades as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td>{{ $u->nombre }}</td>
          <td>{{ $u->direccion }}</td>
          <td>{{ $u->telefono }}</td>
          <td>
            <a href="{{ route('admin.universidades.edit',$u) }}" class="btn btn-warning btn-sm">
              <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.universidades.destroy',$u) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('¿Eliminar esta universidad?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-center p-4">Sin registros</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer">
    {{ $universidades->links() }}
  </div>
</div>
@endsection



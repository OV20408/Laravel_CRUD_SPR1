@extends('layouts.admin')
@section('title','Roles')

@section('content')
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h3 class="card-title mb-0">Listado de roles</h3>
      <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Nuevo
      </a>
    </div>

    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th style="width:80px">ID</th>
            <th>Nombre</th>
            <th style="width:160px">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($roles as $rol)
            <tr>
              <td>{{ $rol->id }}</td>
              <td>{{ $rol->nombre }}</td>
              <td>
                <a href="{{ route('admin.roles.edit',$rol) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('admin.roles.destroy',$rol) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('¿Eliminar este rol?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center p-4">Sin registros</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer">
      {{ $roles->links() }}
    </div>
  </div>
@endsection

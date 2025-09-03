@extends('layouts.admin')
@section('title','Necesidades')

@section('content')
@if(session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h3 class="card-title mb-0">Listado de necesidades</h3>
    <a href="{{ route('admin.necesidades.create') }}" class="btn btn-primary btn-sm">
      <i class="fas fa-plus"></i> Nueva
    </a>
  </div>

  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead>
      <tr>
        <th style="width:80px">ID</th>
        <th>Descripción</th>
        <th>Tipo</th>
        <th style="width:160px">Acciones</th>
      </tr>
      </thead>
      <tbody>
      @forelse($necesidades as $n)
        <tr>
          <td>{{ $n->id }}</td>
          <td>{{ $n->descripcion }}</td>
          <td>{{ $n->tipo }}</td>
          <td>
            <a href="{{ route('admin.necesidades.edit',$n) }}" class="btn btn-warning btn-sm">
              <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.necesidades.destroy',$n) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('¿Eliminar esta necesidad?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center p-4">Sin registros</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer">
    {{ $necesidades->links() }}
  </div>
</div>
@endsection



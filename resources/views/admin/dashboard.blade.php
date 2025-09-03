@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

{{-- Small boxes --}}
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3>{{ $counts['universidades'] }}</h3>
        <p>Universidades</p>
      </div>
      <div class="icon"><i class="fas fa-university"></i></div>
      <a href="{{ route('admin.universidades.index') }}" class="small-box-footer">
        Ver más <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ $counts['necesidades'] }}</h3>
        <p>Necesidades</p>
      </div>
      <div class="icon"><i class="fas fa-notes-medical"></i></div>
      <a href="{{ route('admin.necesidades.index') }}" class="small-box-footer">
        Ver más <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>{{ $counts['capacitaciones'] }}</h3>
        <p>Capacitaciones</p>
      </div>
      <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
      <a href="{{ route('admin.capacitaciones.index') }}" class="small-box-footer">
        Ver más <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3>{{ $counts['roles'] }}</h3>
        <p>Roles</p>
      </div>
      <div class="icon"><i class="fas fa-user-shield"></i></div>
      <a href="{{ route('admin.roles.index') }}" class="small-box-footer">
        Ver más <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
</div>

{{-- Quick actions --}}
<div class="row">
  <div class="col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-info"><i class="fas fa-plus"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Crear Universidad</span>
        <span class="info-box-number">Atajo rápido</span>
        <a class="stretched-link" href="{{ route('admin.universidades.create') }}"></a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-success"><i class="fas fa-plus-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Crear Necesidad</span>
        <span class="info-box-number">Atajo rápido</span>
        <a class="stretched-link" href="{{ route('admin.necesidades.create') }}"></a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-warning"><i class="fas fa-chalkboard"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Crear Capacitación</span>
        <span class="info-box-number">Atajo rápido</span>
        <a class="stretched-link" href="{{ route('admin.capacitaciones.create') }}"></a>
      </div>
    </div>
  </div>
</div>

{{-- Últimas + Knob --}}
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0"><i class="fas fa-university mr-1"></i> Últimas Universidades</h3>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:80px">ID</th>
              <th>Nombre</th>
              <th>Teléfono</th>
              <th style="width:60px">Acción</th>
            </tr>
          </thead>
          <tbody>
            @forelse($ultimasUniversidades as $u)
              <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->nombre }}</td>
                <td>{{ $u->telefono }}</td>
                <td>
                  <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.universidades.edit',$u) }}">
                    <i class="fas fa-edit"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center p-3">Sin registros</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer text-right">
        <a href="{{ route('admin.universidades.index') }}" class="btn btn-sm btn-secondary">Ver todo</a>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0"><i class="fas fa-chart-pie mr-1"></i> Vista rápida de Capacitaciones</h3>
      </div>
      <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 220px;">
        <div class="text-center">
          <input
            type="text"
            class="knob"
            value="{{ $counts['capacitaciones'] }}"
            data-min="0"
            data-max="{{ max(10, $counts['capacitaciones'] + 5) }}"
            data-width="140"
            data-height="140"
            data-fgColor="#f39c12"
            data-thickness="0.15"
            data-readOnly="true"
          >
          <div class="mt-2 font-weight-bold">Capacitaciones</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Últimas Necesidades --}}
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0"><i class="fas fa-notes-medical mr-1"></i> Últimas Necesidades</h3>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th style="width:80px">ID</th>
              <th>Descripción</th>
              <th>Tipo</th>
              <th style="width:60px">Acción</th>
            </tr>
          </thead>
          <tbody>
            @forelse($ultimasNecesidades as $n)
              <tr>
                <td>{{ $n->id }}</td>
                <td>{{ $n->descripcion }}</td>
                <td>{{ $n->tipo }}</td>
                <td>
                  <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.necesidades.edit',$n) }}">
                    <i class="fas fa-edit"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center p-3">Sin registros</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer text-right">
        <a href="{{ route('admin.necesidades.index') }}" class="btn btn-sm btn-secondary">Ver todo</a>
      </div>
    </div>
  </div>
</div>

@endsection

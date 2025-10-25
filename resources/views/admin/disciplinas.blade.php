@extends('layouts.app')
@section('title','Panel Admin — Disciplinas')

@section('content')
<section class="section">
  <div class="container" style="max-width:1200px">

    <div class="center" style="margin-bottom:12px">
      <img src="{{ asset('images/logo-juga.png') }}" alt="logo juga" style="height:60px"
           onerror="this.style.display='none'">
    </div>

    <h2 class="h2">Panel Administrativo - Disciplinas</h2>
    
    {{-- Navegación del admin --}}
    @include('admin.partials.admin-nav')

    @if (session('status'))
       <div class="mt-4" style="color:#0a7d1c; padding:12px; background:#e8f5e8; border-radius:4px;">
         {{ session('status') }}
       </div>
    @endif

    <div class="card mt-4">
      <h3 style="margin-bottom:12px;">Disciplinas</h3>
      <p style="margin:0;color:#666;">La creación de disciplinas desde este panel está deshabilitada. Usa los seeders o contacta al administrador para agregar nuevas disciplinas.</p>
    </div>

    <div class="card mt-6">
      <h3 style="margin-bottom:16px;">Disciplinas Registradas ({{ $disciplinas->count() }})</h3>
      
      @if($disciplinas->count() > 0)
        <div style="overflow-x:auto;">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:#f5f5f5; border-bottom:2px solid #ddd;">
                <th style="padding:12px; text-align:left;">ID</th>
                <th style="padding:12px; text-align:left;">Nombre</th>
                <th style="padding:12px; text-align:left;">Descripción</th>
                <th style="padding:12px; text-align:left;">Estado</th>
                <th style="padding:12px; text-align:left;">Inscripciones</th>
                <th style="padding:12px; text-align:left;">Fecha Creación</th>
              </tr>
            </thead>
            <tbody>
              @foreach($disciplinas as $disciplina)
                <tr style="border-bottom:1px solid #eee;">
                  <td style="padding:12px;"><strong>{{ $disciplina->id }}</strong></td>
                  <td style="padding:12px;">
                    <form action="{{ route('admin.disciplinas.update', $disciplina->id) }}" method="POST" style="display:flex; gap:8px; align-items:center;">
                      @csrf
                      @method('PUT')
                      <input name="nombre" value="{{ $disciplina->nombre }}" required style="padding:6px;" />
                  </td>
                  <td style="padding:12px; max-width:300px;">
                    {{ Str::limit($disciplina->descripcion, 100) }}
                  </td>
                  <td style="padding:12px;">
                      <input type="checkbox" name="activo" {{ $disciplina->activo ? 'checked' : '' }} />
                  </td>
                  <td style="padding:12px;">
                    <span style="background:#e3f2fd; color:#1976d2; padding:4px 8px; border-radius:4px; font-size:12px;">
                      {{ $disciplina->inscripciones_count }} inscripciones
                    </span>
                  </td>
                  <td style="padding:12px; font-size:12px; color:#666;">
                    {{ $disciplina->created_at->format('d/m/Y') }}
                  </td>
                  <td style="padding:12px;">
                      <button class="btn btn-primary" type="submit">Guardar</button>
                    </form>
                    <form action="{{ route('admin.disciplinas.destroy', $disciplina->id) }}" method="POST" style="display:inline; margin-left:8px;">
                      @csrf
                      @method('DELETE')
                      <button class="btn" style="background:#f44336; color:white; border:none; padding:6px 10px;">Eliminar</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div style="text-align:center; padding:40px;">
          <h4 style="color:#666;">No hay disciplinas registradas</h4>
          <p style="color:#999; margin-top:8px;">Las disciplinas se crean automáticamente con los seeders.</p>
        </div>
      @endif
    </div>

  </div>
</section>
@endsection
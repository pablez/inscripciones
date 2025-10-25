@extends('layouts.app')
@section('title','Panel Admin — Deportes')

@section('content')
<section class="section" style="background-image: url('{{ asset('images/03-fondo.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
  <div class="container" style="max-width:1200px">

    <div class="center" style="margin-bottom:12px">
      <img src="{{ asset('images/logo-juga.png') }}" alt="logo juga" style="height:60px"
           onerror="this.style.display='none'">
    </div>

    <h2 class="h2">Panel Administrativo - Deportes</h2>
    
    {{-- Navegación del admin --}}
    @include('admin.partials.admin-nav')

    @if (session('status'))
       <div class="mt-4" style="color:#0a7d1c; padding:12px; background:#e8f5e8; border-radius:4px;">
         {{ session('status') }}
       </div>
    @endif

    {{-- Formulario de creación eliminado por decisión administrativa --}}

    <div class="card mt-6">
      <h3 style="margin-bottom:16px;">Deportes Registrados ({{ $deportes->count() }})</h3>
      
      @if($deportes->count() > 0)
        <div style="overflow-x:auto;">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:#f5f5f5; border-bottom:2px solid #ddd;">
                <th style="padding:12px; text-align:left;">ID</th>
                <th style="padding:12px; text-align:left;">Nombre</th>
                <th style="padding:12px; text-align:left;">Descripción</th>
                <th style="padding:12px; text-align:left;">Fecha Creación</th>
              </tr>
            </thead>
            <tbody>
              @foreach($deportes as $deporte)
                <tr style="border-bottom:1px solid #eee;">
                  <td style="padding:12px;"><strong>{{ $deporte->id }}</strong></td>
                  <td style="padding:12px;">
                    <strong>{{ $deporte->nombre }}</strong>
                  </td>
                  <td style="padding:12px; max-width:400px;">
                    {{ $deporte->descripcion }}
                  </td>
                  <td style="padding:12px; font-size:12px; color:#666;">
                    {{ $deporte->created_at->format('d/m/Y') }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div style="text-align:center; padding:40px;">
          <h4 style="color:#666;">No hay deportes registrados</h4>
          <p style="color:#999; margin-top:8px;">Los deportes se crean automáticamente con los seeders.</p>
        </div>
      @endif
    </div>

  </div>
</section>
@endsection
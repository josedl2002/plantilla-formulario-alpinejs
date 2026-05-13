@extends('layouts.app')
@section('title', 'Página no encontrada')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-6 col-lg-5 text-center">
        <div class="mb-4" style="font-size: 80px; line-height: 1; font-weight: 700; color: #0D6EFD;">404</div>
        <h4 class="fw-semibold mb-2">Página no encontrada</h4>
        <p class="text-muted mb-4">La página que buscas no existe o ha sido movida.</p>
        <a href="{{ url('/') }}" class="btn btn-primary px-4">Volver al inicio</a>
    </div>
</div>
@endsection

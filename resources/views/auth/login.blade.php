@extends('layouts.app')
@section('title', 'Iniciar Sesión')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#0D6EFD" viewBox="0 0 16 16" role="img" aria-label="Icono de sesión">
                        <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                    </svg>
                    <h4 class="fw-semibold mt-2 mb-1">Iniciar Sesión</h4>
                    <p class="text-muted small mb-0">Acceda al panel de administración</p>
                </div>

                <form method="POST" action="{{ route('login') }}"
                      x-data="{ showPass: false }"
                      onsubmit="var btn=this.querySelector('button[type=submit]'); btn.disabled=true; btn.innerHTML='<span class=\'spinner-border spinner-border-sm me-2\'></span>Ingresando...'">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label small fw-medium">Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-secondary border-end-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#6C757D" viewBox="0 0 16 16" aria-hidden="true">
                                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                </svg>
                            </span>
                            <input type="text" name="username" id="username"
                                   class="form-control @error('username') is-invalid @enderror"
                                   value="{{ old('username') }}" required autofocus autocomplete="username"
                                   aria-describedby="username-error"
                                   placeholder="Ingrese su usuario">
                            @error('username')
                                <div class="invalid-feedback" id="username-error" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zM7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/></svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-medium">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-secondary border-end-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#6C757D" viewBox="0 0 16 16" aria-hidden="true">
                                    <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                                </svg>
                            </span>
                            <input :type="showPass ? 'text' : 'password'"
                                   name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="current-password"
                                   aria-describedby="password-error"
                                   placeholder="Ingrese su contraseña">
                            <button type="button" class="input-group-text bg-body-secondary"
                                    @click="showPass = !showPass"
                                    :aria-label="showPass ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                                    tabindex="-1">
                                <template x-if="!showPass">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#6C757D" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486z"/>
                                        <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829z"/>
                                        <path d="M8.874 11.514a3.5 3.5 0 0 1-3.387-3.387l-3.2-3.2a.5.5 0 1 1 .708-.708l12 12a.5.5 0 0 1-.708.708z"/>
                                    </svg>
                                </template>
                                <template x-if="showPass">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#6C757D" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486z"/>
                                        <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/>
                                    </svg>
                                </template>
                            </button>
                            @error('password')
                                <div class="invalid-feedback" id="password-error" role="alert">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium d-flex align-items-center justify-content-center gap-2">
                        Ingresar
                    </button>
                </form>
            </div>
        </div>
        <p class="text-center text-muted small mt-3 mb-0">
            &larr; <a href="{{ route('empresa-pasaje.create') }}" class="text-decoration-none" tabindex="-1">Volver al formulario</a>
        </p>
    </div>
</div>
@endsection

@push('styles')
<style>
.input-group-text:last-child { cursor: pointer; }
.input-group-text:last-child:hover { background-color: #e9ecef !important; }
</style>
@endpush

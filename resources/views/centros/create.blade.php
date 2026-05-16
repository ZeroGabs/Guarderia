
@extends('layouts.app')

@section('content')
<!-- Fuentes e Iconos -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">

<div class="container py-5" style="font-family: 'Nunito', sans-serif;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <!-- Botón Volver -->
            <a href="{{ route('centros.index') }}" class="btn btn-link text-decoration-none mb-3" style="color: #546e7a;">
                <i class="bi bi-arrow-left-circle"></i> Regresar
            </a>

            <!-- Tarjeta -->
            <div class="card border-0 shadow-lg" style="border-radius: 30px;">
                
                <!-- Encabezado -->
                <div class="p-4 text-center" style="background-color: #e3f2fd; border-bottom: 5px solid #90caf9; border-radius: 30px 30px 0 0;">
                    <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 60px; height: 60px; color: #1e88e5;">
                        <i class="bi bi-shop fs-2"></i>
                    </div>
                    <h2 class="fw-bold m-0" style="color: #546e7a;">Nuevo Centro</h2>
                </div>

                <div class="card-body p-5">
                    <form action="{{ route('centros.store') }}" method="POST">
                        @csrf

                        <!-- Nombre del Centro -->
                        <div class="mb-4">
                            <label for="nombre" class="form-label fw-bold" style="color: #1e88e5;">
                                <i class="bi bi-pencil-fill"></i> Nombre de la Sede
                            </label>
                            <input type="text" name="nombre" id="nombre" 
                                   class="form-control form-control-lg @error('nombre') is-invalid @enderror" 
                                   style="border-radius: 15px; border: 2px solid #e3f2fd;"
                                   placeholder="Ej. Sede Norte" value="{{ old('nombre') }}" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Costo -->
                        <div class="mb-4">
                            <label for="costo" class="form-label fw-bold" style="color: #43a047;">
                                <i class="bi bi-cash-coin"></i> Costo
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-radius: 15px 0 0 15px; border: 2px solid #e8f5e9; border-right: none;">
                                    <i class="bi bi-currency-dollar"></i>
                                </span>
                                <input type="number" step="0.01" name="costo" id="costo" 
                                       class="form-control form-control-lg @error('costo') is-invalid @enderror" 
                                       style="border-radius: 0 15px 15px 0; border: 2px solid #e8f5e9;"
                                       placeholder="0.00" value="{{ old('costo') }}" required>
                            </div>
                            @error('costo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Botón Guardar -->
                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-lg btn-primary shadow" 
                                    style="border-radius: 20px; padding: 12px; font-weight: 900; background-color: #4fc3f7; border: none;">
                                <i class="bi bi-check-circle-fill me-2"></i> GUARDAR CENTRO
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
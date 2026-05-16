@extends('layouts.app')

@section('content')
<!-- Fuentes e Iconos -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">

<div class="container py-5" style="font-family: 'Nunito', sans-serif;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <!-- Navegación superior -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('centros.index') }}" class="btn btn-link text-decoration-none p-0" style="color: #546e7a;">
                    <i class="bi bi-arrow-left-circle-fill fs-4"></i> Volver al listado
                </a>
                <div class="btn-group">
                    <a href="{{ route('centros.edit', $centro->id_centro) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-2">
                        <i class="bi bi-pencil-fill"></i> Editar
                    </a>
                </div>
            </div>

            <!-- Tarjeta de Detalle Estilo "Gafete" -->
            <div class="card border-0 shadow-lg" style="border-radius: 40px; overflow: hidden;">
                
                <!-- Franja decorativa superior -->
                <div style="height: 20px; background: linear-gradient(90deg, #ff8a65, #ffb74d, #4fc3f7, #81c784);"></div>

                <div class="card-body p-5 text-center">
                    
                    <!-- Icono Gigante del Centro -->
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center shadow-sm" 
                         style="width: 120px; height: 120px; background-color: #f3e5f5; border-radius: 35px; color: #9c27b0; border: 4px solid #fff;">
                        <i class="bi bi-shop-window" style="font-size: 4rem;"></i>
                    </div>

                    <!-- Información Principal -->
                    <h1 class="fw-black mb-1" style="color: #2c3e50; font-weight: 900;">{{ $centro->nom }}</h1>
                    <span class="badge rounded-pill px-3 py-2 mb-4" style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9;">
                        <i class="bi bi-check-circle-fill"></i> Centro Activo
                    </span>

                    <hr class="my-4" style="border-top: 3px dotted #eee;">

                    <!-- Bloques de Datos -->
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-4 rounded-4" style="background-color: #fff9c4; border: 2px dashed #fbc02d;">
                                <small class="text-uppercase fw-bold text-muted d-block mb-1">Costo de Inscripción / Mensualidad</small>
                                <h2 class="display-5 fw-bold m-0" style="color: #f57f17;">
                                    ${{ number_format($centro->costo, 2) }}
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
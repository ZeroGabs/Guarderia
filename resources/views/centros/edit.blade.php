@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">

<div class="container py-5" style="font-family: 'Nunito', sans-serif;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="mb-3">
                <a href="{{ route('centros.index') }}" class="btn btn-link text-decoration-none p-0" style="color: #546e7a;">
                    <i class="bi bi-arrow-left-circle-fill fs-5"></i> Cancelar y volver
                </a>
            </div>

            <div class="card border-0 shadow-lg" style="border-radius: 30px; overflow: hidden;">
                
                <div class="p-4 text-center" style="background-color: #fff3e0; border-bottom: 5px solid #ffb74d;">
                    <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 60px; height: 60px; color: #f57f17;">
                        <i class="bi bi-pencil-square fs-2"></i>
                    </div>
                    <h2 class="fw-bold m-0" style="color: #546e7a;">Editar Centro</h2>
                    <p class="text-muted mb-0">Actualiza la información de la sede</p>
                </div>

                <div class="card-body p-5 bg-white">
                    <form action="{{ route('centros.update', $centro->id_centro) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nom" class="form-label fw-bold" style="color: #1e88e5;">
                                <i class="bi bi-alphabet-uppercase"></i> Nombre de la Sede
                            </label>
                            <input type="text" name="nom" id="nom" 
                                   class="form-control form-control-lg @error('nom') is-invalid @enderror" 
                                   style="border-radius: 15px; border: 2px solid #e3f2fd; background-color: #fcfdfe;"
                                   value="{{ old('nom', $centro->nom) }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="costo" class="form-label fw-bold" style="color: #43a047;">
                                <i class="bi bi-cash-coin"></i> Costo Mensual
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white" style="border-radius: 15px 0 0 15px; border: 2px solid #e8f5e9; border-right: none;">
                                    <i class="bi bi-currency-dollar"></i>
                                </span>
                                <input type="number" step="0.01" name="costo" id="costo" 
                                       class="form-control form-control-lg @error('costo') is-invalid @enderror" 
                                       style="border-radius: 0 15px 15px 0; border: 2px solid #e8f5e9; background-color: #f9fdfa;"
                                       value="{{ old('costo', $centro->costo) }}" required>
                            </div>
                            @error('costo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-lg shadow" 
                                    style="border-radius: 20px; padding: 15px; font-weight: 900; background-color: #ffb74d; color: white; border: none;">
                                <i class="bi bi-arrow-repeat me-2"></i> ACTUALIZAR DATOS
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <p class="text-center mt-3 text-muted small">
                Editando registro ID: #{{ $centro->id_centro }}
            </p>

        </div>
    </div>
</div>
@endsection
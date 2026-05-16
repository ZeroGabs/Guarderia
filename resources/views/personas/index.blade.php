@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">

<div class="container py-5" style="font-family: 'Nunito', sans-serif;">
    
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold" style="color: #ef5350;">
                <i class="bi bi-shop text-warning"></i> Personas Registradas
            </h1>
            <p class="lead text-muted">Gestión de las personas y detalles.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{url('personas/create')}}" class="btn btn-lg btn-primary rounded-pill shadow-sm px-4">
                <i class="bi bi-plus-circle-fill"></i> Agregar a una Persona
            </a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($personas as $persona)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 30px; border-bottom: 8px solid #b2dfdb !important;">
                <div class="card-body p-4">
                    
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px; background-color: #e3f2fd; color: #1e88e5;">
                            <i class="bi bi-house-heart-fill fs-3"></i>
                        </div>
                        <span class="badge rounded-pill px-3 py-2" style="background-color: #fff9c4; color: #f57f17; border: 1px solid #fbc02d;">
                            Fecha de nacimiento: {{ $persona->fecha_nac }}
                        </span>
                    </div>

                    <h3 class="fw-bold mb-2" style="color: #546e7a;">{{ $persona->nom }}</h3>
                    <h3 class="fw-bold mb-2" style="color: #546e7a;">{{ $persona->ap }}</h3>
                    <h3 class="fw-bold mb-2" style="color: #546e7a;">{{ $persona->am }}</h3>

                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <a href="{{ route('personas.show', $persona->id_persona) }}" class="btn btn-link text-decoration-none fw-bold p-0" style="color: #4fc3f7;">
                            Ver detalles <i class="bi bi-arrow-right"></i>
                        </a>
                        <div class="btn-group">
                            <a href="{{route("personas.edit",$persona->id_persona) }}" class="btn btn-sm btn-light rounded-circle me-2 shadow-sm" title="Editar">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <form action="{{route("personas.destroy",$persona->id_persona)}}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light rounded-circle shadow-sm" title="Eliminar">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="display-1 text-muted mb-4"><i class="bi bi-emoji-frown"></i></div>
            <h3 class="text-muted">No hemos encontrado centros registrados</h3>
            <p>Comienza creando el primer centro para tu red de guarderías.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<!-- Fuentes e Iconos -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">

<div style="font-family: 'Nunito', sans-serif; background-color: #f8f9fa; min-height: 100vh;">
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm" style="border-bottom: 5px solid #fff9c4;">
        <div class="container">
            <a class="navbar-brand fw-bolder" href="#" style="color: #ff8a65; font-size: 1.5rem;">
                <i class="bi bi-balloon-heart-fill"></i> Guarderias Valle de Bravo
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-bold px-3" href="#"><i class="bi bi-house-door-fill text-info"></i> Inicio</a></li>
                    <!-- Link a Centros en Navbar -->
                    <li class="nav-item"><a class="nav-link fw-bold px-3" href="{{ route('centros.index') }}"><i class="bi bi-shop text-success"></i> Centros</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3" href="{{ route('personas.index') }}"><i class="bi bi-people-fill text-warning"></i> Personas</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-outline-primary rounded-pill px-4" href="#">Mi Cuenta</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header style="background-color: #e3f2fd; padding: 40px 0; text-align: center; position: relative;">
        <div class="container">
            <h1 class="display-4 fw-black" style="color: #ef5350; font-weight: 900;">Panel de Control</h1>
            <p class="lead text-muted">¿Qué sección deseas gestionar hoy?</p>
        </div>
    </header>

    <!-- Grid de Accesos Directos -->
    <main class="container my-5">
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 25px; background-color: #e8f5e9; transition: transform 0.2s;">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm" style="width: 70px; height: 70px; color: #43a047;">
                        <i class="bi bi-shop fs-2"></i>
                    </div>
                    <h4 class="fw-bold">Centros</h4>
                    <p class="small text-muted">Sedes, capacidad y ubicaciones.</p>
                    <a href="{{ route('centros.index') }}" class="btn btn-success rounded-pill w-100 mt-auto fw-bold">Ver Centros</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 25px; background-color: #fff9c4; transition: transform 0.2s;">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm" style="width: 70px; height: 70px; color: #fbc02d;">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold">Personas</h4>
                    <p class="small text-muted">Alumnos, padres y personal.</p>
                    <a href="{{ route('personas.index') }}" class="btn btn-warning text-white rounded-pill w-100 mt-auto fw-bold">Gestionar</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 25px; background-color: #fce4ec; transition: transform 0.2s;">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm" style="width: 70px; height: 70px; color: #ec407a;">
                        <i class="bi bi-heart-pulse-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold">Salud</h4>
                    <p class="small text-muted">Alergias y registros médicos.</p>
                    <a href="{{ route('baja_ninios.index') }}" class="btn btn-danger rounded-pill w-100 mt-auto fw-bold">Revisar</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 25px; background-color: #e1f5fe; transition: transform 0.2s;">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm" style="width: 70px; height: 70px; color: #0288d1;">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold">Menús</h4>
                    <p class="small text-muted">Detalles de los platillos</p>
                    <a href="{{ route('menus.index') }}" class="btn btn-primary rounded-pill w-100 mt-auto fw-bold">Revisar</a>
                </div>
            </div>

        </div>
    </main>

    <footer class="text-center py-4 border-top bg-white mt-5">
        <p class="text-muted mb-0">© {{ date('Y') }} Guardería - Dashboard</p>
    </footer>
</div>
@endsection
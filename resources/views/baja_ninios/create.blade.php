@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro Bajas de Niños</h4>
                </div>

                <div class="card-body">
                    <form action="{{route('baja_ninios.store')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_ninio" class="form-label">Id Baja del Niño</label>
                                <input type="number" class="form-control" id="id_ninio" name="id_ninio" placeholder="Ej. 1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="motivo" class="form-label">Motivo de la baja</label>
                                <input type="text" class="form-control" id="motivo" name="motivo" placeholder="">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="fecha" name="fecha">
                        </div>
                        
                        <div class="d-grid">
                            <button class="btn btn-success">
                                Guardar
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Familiares</h4>
                </div>

                <div class="card-body">
                    <form action="{{route('familiares.store')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_fam" class="form-label">Id Familiar</label>
                                <input type="number" class="form-control" id="id_fam" name="id_fam" placeholder="Ej. 1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="id_persona" class="form-label">Id Persona</label>
                                <input type="number" class="form-control" id="id_persona" name="id_persona" placeholder="Ej. 1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="DNI" class="form-label">DNI</label>
                            <input type="number" class="form-control" id="DNI" name="DNI">
                        </div>

                        <div class="mb-3">
                            <label for="dir" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="dir" name="dir" placeholder="Ej. Valle de Bravo">
                        </div>

                        <div class="mb-3">
                            <label for="id_parentezco" class="form-label">Id Parentezco del niño</label>
                            <input type="number" class="form-control" id="id_parentezco" name="id_parentezco" placeholder="Ej. 1">
                        </div>

                        <div class="mb-3">
                            <label for="id_ninio" class="form-label">Id del Niño al que es familiar</label>
                            <input type="number" class="form-control" id="id_regcuenta" name="id_regcuenta" placeholder="Ej. 5001">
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

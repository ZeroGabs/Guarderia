@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Agregar un Familiar</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{url("familiares")}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="DNI" class="form-label">DNI</label>
                            <input type="number" class="form-control" id="DNI" name="DNI" placeholder="">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="dir" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="dir" name="dir">
                    </div>

                    <div class="col-md-8 mb-4">
                            <label for="id_persona" class="form-label">No. Persona</label>
                            <input type="number" class="form-control" id="id_persona" name="id_persona" placeholder="">
                    </div>

                     <div class="col-md-8 mb-4">
                            <label for="id_parentezco" class="form-label">No. Parentezco</label>
                            <input type="number" class="form-control" id="id_parentezco" name="id_parentezco" placeholder="">
                    </div>

                     <div class="col-md-8 mb-4">
                            <label for="id_ninio" class="form-label">No. Niño del que es familiar</label>
                            <input type="number" class="form-control" id="id_ninio" name="id_ninio" placeholder="">
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="reset" class="btn btn-outline-secondary">
                            Limpiar
                        </button>

                        <button type="submit" class="btn btn-success px-4">
                            Guardar
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </div>
</div>

@endsection
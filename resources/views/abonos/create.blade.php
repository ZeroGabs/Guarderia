@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Crear un abono</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{url("abonos")}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="cantidad" class="form-label">Cantidad</label>
                            <input type="number" class="form-control" id="cantidad" name="cantidad" placeholder="">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha">
                    </div>

                    <div class="mb-4">
                        <label for="id_regcuenta" class="form-label">No. de Cuenta</label>
                        <input type="number" class="form-control" id="id_regcuenta" name="id_regcuenta">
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
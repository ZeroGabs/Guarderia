@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0"> Editar a {{$registro_cuenta->cuenta}}</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{route("$registro_cuentas.update",$registro_cuenta)}}" method="post">
                    @csrf
                    @method("PUT")
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="cuenta" class="form-label">Cuenta</label>
                            <input type="number" class="form-control" id="cuenta" name="cuenta" placeholder="" value="{{$registro_cuenta->cuenta}}">
                        </div>
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="id_fam" class="form-label">No. del Familiar</label>
                            <input type="number" class="form-control" id="id_fam" name="id_fam" placeholder="" value="{{$registro_cuenta->id_fam}}">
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
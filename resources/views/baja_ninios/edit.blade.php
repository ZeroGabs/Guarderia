@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0"> Editar a {{$baja_ninio->motivo}}</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{route("baja_ninios.update",$baja_ninio)}}" method="post">
                    @csrf
                    @method("PUT")
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="id_ninio" class="form-label">No. de Niño</label>
                            <input type="number" class="form-control" id="id_ninio" name="id_ninio" placeholder="" value="{{$baja_ninio->id_ninio}}">
                    </div>
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="motivo" class="form-label">Motivo de la baja</label>
                            <input type="text" class="form-control" id="motivo" name="motivo" placeholder="" value="{{$baja_ninio->motivo}}">
                    </div>

                    <div class="mb-4">
                        <label for="fecha" class="form-label">Fecha de la baja</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" value="{{$baja_ninio->fecha}}">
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
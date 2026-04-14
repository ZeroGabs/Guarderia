@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0"> Editar a {{$ninio->matricula}}</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{route("ninios.update",$ninio)}}" method="post">
                    @csrf
                    @method("PUT")
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="matricula" class="form-label">Matrícula</label>
                            <input type="number" class="form-control" id="matricula" name="matricula" placeholder="" value="{{$ninio->matricula}}">
                        </div>
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="id_persona" class="form-label">Persona</label>
                            <input type="number" class="form-control" id="id_persona" name="id_persona" placeholder="" value="{{$ninio->id_persona}}">
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="id_centro" class="form-label">Centro al que esta afiliado</label>
                            <input type="number" class="form-control" id="id_centro" name="id_centro" placeholder="" value="{{$ninio->id_centro}}">
                    </div>

                    <div class="mb-4">
                        <label for="fecha" class="form-label">Fecha de Inscripción</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" value="{{$ninio->fecha}}">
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
@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0"> Editar a {{$familiar->DNI}}</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{route("familiares.update",$familiar)}}" method="post">
                    @csrf
                    @method("PUT")
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="DNI" class="form-label">DNI</label>
                            <input type="number" class="form-control" id="DNI" name="DNI" placeholder="" value="{{$familiar->DNI}}">
                        </div>
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="dir" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="dir" name="dir" placeholder="" value="{{$familiar->dir}}">
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="id_persona" class="form-label">Persona</label>
                            <input type="number" class="form-control" id="id_persoma" name="id_persona" placeholder="" value="{{$familiar->id_persona}}">
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="id_parentezco" class="form-label">Parentezco del Niño</label>
                            <input type="number" class="form-control" id="id_parentezco" name="id_parentezco" placeholder="" value="{{$familiar->id_parentezco}}">
                    </div>

                    <div class="col-md-8 mb-3">
                            <label for="id_ninio" class="form-label">Niño</label>
                            <input type="number" class="form-control" id="id_ninio" name="id_ninio" placeholder="" value="{{$familiar->id_ninio}}">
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
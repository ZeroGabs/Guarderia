@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Familiares</h4>
            </div>
            <div class="row">
                <div class="col-1">
                    <a  class="btn btn-success px-4 mt-4" href="{{url('familiares/create')}}">
                        Registrar
                    </a>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                    <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>DNI</th>
                        <th>Dirección</th>
                        <th>Nombre</th>
                        <th>Parentezco</th>
                        <th>Nombre del Niño al que es familia</th>
                        <th>Acciones</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($familiares as $familiar)
                        <tr>
                            <td class="fw-bold">{{$loop->index+1}}</td>
                            <td>{{$familiar->DNI}}</td>
                            <td>{{$familiar->dir}}</td>
                            <td>{{$familiar->nombre_familiar}}</td>
                            <td>{{$familiar->parentesco}}</td>
                            <td>{{$familiar->nombre_ninio}}</td>
                            <td>
                                <a  class="btn btn-warning px-4 mt-4" href="{{route("familiares.edit",$familiar->id_fam) }}">
                                    Editar
                                </a>

                                <form action="{{route("familiares.destroy",$familiar->id_fam)}}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"  class="btn btn-danger px-4 mt-4">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
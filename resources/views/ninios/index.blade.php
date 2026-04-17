@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Niños</h4>
            </div>
            <div class="row">
                <div class="col-1">
                    <a  class="btn btn-success px-4 mt-4" href="{{url('ninios/create')}}">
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
                        <th>Matrícula</th>
                        <th>Fecha de Incripción</th>
                        <th>Nombre de la persona afiliado</th>
                        <th>Nombre Centro afiliado</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($ninios as $ninio)
                        <tr>
                            <td class="fw-bold">{{$loop->index+1}}</td>
                            <td>{{$ninio->matricula}}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{$ninio->fecha}}
                                </span>
                            </td>
                            <td>{{$ninio->nombre_ninio}}</td>
                            <td>{{$ninio->nombre_centro}}</td>
                            <td>
                                <a  class="btn btn-warning px-4 mt-4" href="{{route("ninios.edit",$ninio->id_ninio) }}">
                                    Editar
                                </a>

                                <form action="{{route("ninios.destroy",$ninio->id_ninio)}}" method="post">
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
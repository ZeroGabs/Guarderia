@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Cuentas</h4>
            </div>
            <div class="row">
                <div class="col-1">
                    <a  class="btn btn-success px-4 mt-4" href="{{url('registro_cuentas/create')}}">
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
                        <th>Cuenta</th>
                        <th>No. del Familiar</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($registro_cuentas as $registro_cuenta)
                        <tr>
                            <td class="fw-bold">{{$loop->index+1}}</td>
                            <td>{{$registro_cuenta->cuenta}}</td>
                            <td>{{$registro_cuenta->nombre_familiar}}</td>
                            <td>
                                <a  class="btn btn-warning px-4 mt-4" href="{{route("registro_cuentas.edit",$registro_cuenta->id_regcuenta) }}">
                                    Editar
                                </a>

                                <form action="{{route("registro_cuentas.destroy",$registro_cuenta->id_regcuenta)}}" method="post">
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
@extends('admin.layout.principal')
@section('encabezado')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 style="color: #341C48" class="m-0">Mostrar usuario</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Usuario {{($data->name)}}</li>
                    <li style="color: #341C48" class="breadcrumb-item">Mostrar Usuario</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card" style="background-color: #341c48;">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                            </tr>
                            <td>{{date_format(date_create($data->created_at), 'd/M/Y H:i')}}</td>
                            <td>{{($data->name)}}</td>
                            <td>{{($data->email)}}</td>
                            </tr>
                            </thead>
                        </table>
                        <a class="btn btn-secondary" style="background-color: #FFC40A;" title="Volver" href="{{route('user.index')}}">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

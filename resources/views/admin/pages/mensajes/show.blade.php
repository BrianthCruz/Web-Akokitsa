@extends('admin.layout.principal')
@section('encabezado')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 style="color: #341C48" class="m-0">Mensajes</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Mensaje de {{($data->nombre)}}</li>
                    <li style="color: #341C48" class="breadcrumb-item">Principal</li>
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
                                <th>Teléfono</th>
                                <th>Correo electrónico</th>
                            </tr>
                            <td>{{date_format(date_create($data->created_at), 'd/M/Y H:i')}}</td>
                            <td>{{($data->nombre)}}</td>
                            <td>{{($data->telefono)}}</td>
                            <td>{{($data->email)}}</td>
                            <tr>
                                <th colspan="4">Mensaje</th>
                            </tr>
                            <tr>
                                <td colspan="4">{{($data->mensaje)}}</td>
                            </tr>
                            </thead>
                        </table>
                        <a class="btn btn-secondary" title="Volver" href="{{route('mns.index')}}" style="background-color: #FFC40A;">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

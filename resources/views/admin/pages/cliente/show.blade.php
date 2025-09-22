@extends('admin.layout.principal')
@section('encabezado')
    @if(Session::has('status'))
        <div class="col-md-12 alert-section">
            <div class="alert alert-{{Session::get('status_type')}}" style="text-align: center; padding: 5px; margin-bottom: 5px;">
            <span style="font-size: 20px; font-weight: bold;">
                {{Session::get('status')}}
                @php
                    Session::forget('status');
                @endphp
            </span>
            </div>
        </div>
    @endif
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 style="color: #341C48" class="m-0">Mostrar cliente</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Mostrar cliente</li>
                    <li style="color: #341C48" class="breadcrumb-item">Clientes</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card" style="background-color: #341C48">
        <div class="card-header" >
            <div class="card-body" >
                <div class="row">

                    <div class="col-lg-12 col-sm-12 col-12">
                        <div class="row" style="float: left;">
                            <a style="margin: 1rem; background-color: #FFC40A;" type="button" href="{{route('cliente.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fa fa-arrow-left"></i></a>
                        </div>
                        <fieldset>
                            <legend style="margin-top: 1rem">
                                Datos del cliente
                            </legend>
                            <div class="row">
                                <div class="col-lg-6 col-sm-6 col-6">
                                    <label>Nombre: <span style="font-weight: 600;">{{$data->nombre}}</span></label><br>
                                    <label>Correo electronico: <span style="font-weight: 600;">{{$data->email}}</span></label>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

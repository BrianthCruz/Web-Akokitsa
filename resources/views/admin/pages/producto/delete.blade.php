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
                <h1 class="m-0" style="color: #341C48">Eliminar producto</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Productos</li>
                    <li style="color: #341C48" class="breadcrumb-item">Eliminar producto</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card" style="background-color: #341c48;">
        <div class="card-header">
        <div class="card-body">
            <div class="row">

                <div class="col-lg-12 col-sm-12 col-12" >
                        <fieldset>
                        <legend>Datos del producto</legend>
                        {!! Form::open (['route' => ['producto.destroy', $data->id], 'method' => 'delete']) !!}
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 col-12" style="margin-bottom: .5rem">
                                <img src="{{URL::asset('imagenes/producto').'/'.$data->imagen}}"
                                     style="width: 300px">
                            </div>
                            <div class="col-lg-4 col-sm-6 col-12">
                                <label>Nombre: <span style="font-weight: 600;">{{$data->nombre}}</span></label><br>
                                <label>Descripción: <span style="font-weight: 600;">{{$data->descripcion}}</span></label><br>
                                <label>Categoría: <span style="font-weight: 600;">{{$data->categoria->nombre}}</span></label><br>
                                <label>Marca: <span style="font-weight: 600;">{{$data->marca->nombre}}</span></label><br>
                                <label>Presentación: <span style="font-weight: 600;">{{$data->presentacion}}</span></label><br>
                                <label>Precio público: <span style="font-weight: 600;">{{$data->precioPublico}}</span></label><br>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-12">
                                <label>Precio compra: <span style="font-weight: 600;">{{$data->precioCompra}}</span></label><br>
                                <label>Precio mayorista: <span style="font-weight: 600;">{{$data->precioMayorista}}</span></label><br>
                                <label>Cantidad disponible: <span style="font-weight: 600;">{{$data->cantidadDisponible}}</span></label><br>
                                <label>Cantidad mínima: <span style="font-weight: 600;">{{$data->cantidadMinima}}</span></label><br>
                                <label>Cantidad máxima: <span style="font-weight: 600;">{{$data->cantidadMaxima}}</span></label><br>
                                <label>Código de barras <span style="font-weight: 600;">{{$data->codigoBarras}}</span></label>
                            </div>
                            <div class="col-lg-6" style="margin: auto; text-align: center; padding-top: 1rem">
                                <h2 style="color: #ff0000; text-align:center;font-weight: 600; background-color: #FFC40A; border-radius: .5rem">¿Estás seguro de que deseas eliminar el registro?</h2>
                                <a style="margin: 1rem;background-color: #FFC40A;" type="button" href="{{route('producto.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fa fa-arrow-left"></i></a>
                                <button style="margin: 1rem;" type="submit" class="btn btn-success" title="Eliminar producto"><i class="fas fa-solid fa-check-circle"></i></button>

                            </div>
                        </div>

                        {!!Form::close() !!}

                    </fieldset>
                </div>
            </div>
        </div>
        </div>
    </div>
@endsection

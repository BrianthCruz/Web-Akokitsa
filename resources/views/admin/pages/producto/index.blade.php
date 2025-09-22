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
                <h1 class="m-0" style="color: #341C48">Productos</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Productos</li>
                    <li style="color: #341C48" class="breadcrumb-item">Principal</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    @canany(['Administrador', 'Trabajador'])
    <div class="card" style="background-color: #341c48;">
        <div class="card-header">
            <ul style="text-align: end; margin:0;">
                @canany(['Administrador','Trabajador'])
                <a type="button" style="background-color: #FFC40A; border-color:#FFC40A;color: #341C48; font-weight: 900" href="{{route('producto.create')}}" class="btn btn-primary"
                   title="Registrar nuevo producto">
                    <i style="margin-right: 5px;" class="fa fa-plus"></i>Nuevo producto</a>
                @endcanany
            </ul>
        </div>
        <div class="card-body" style="padding-top: 0">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-7 col-sm-7 col-7">
                                <h6>{{$data->total()}} productos encontrados <br>
                                    Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} <br>Productos por página
                                    {{($data->total()==0) ? '0' : $data->perPage()}}</h6>
                            </div>
                            <div class="col-lg-5 col-sm-12 col-12">
                                <form action="{{route('producto.index')}}" method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" value="{{$search}}"
                                               placeholder="Dato a buscar">
                                        <span class="input-group-text">
                                            <button style="background-color: #FFC40A; border-color:#FFC40A;color: #341C48; font-weight: 900" class="btn btn-primary" type="submit">Buscar</button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Presentación</th>
                                <th>Cantidad disponible</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td><img src="{{URL::asset('imagenes/producto').'/'.$row->imagen}}"
                                             style="width: 100px">
                                    </td>
                                    <td>{{$row->nombre}}</td>
                                    <td>{{$row->presentacion}}</td>
                                    <td>{{$row->cantidadDisponible}}</td>
                                    <td>
                                        <a style="margin-bottom: .5rem;margin-top: .5rem"class="btn btn-success" href="{{route('producto.show',$row->id)}}"
                                           title="Mostrar categoria"><i class="fas fa-solid fa-eye"></i></a>
                                        @canany(['Administrador','Trabajador'])
                                        <a style="margin-bottom: .5rem;margin-top: .5rem"class="btn btn-warning" href="{{route('producto.edit',$row->id)}}"
                                           title="Mostrar categoria a editar"><i class="fas fa-solid fa-pen"></i></a>
                                        @endcanany
                                        @canany(['Administrador','Trabajador'])
                                            <a style="margin-bottom: .5rem;margin-top: .5rem"class="btn btn-danger" href="{{route('producto.delete',$row->id)}}"
                                           title="Eliminar categoria"><i class="fas fa-solid fa-trash"></i></a>
                                        @endcanany
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $data->setPath(route('producto.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcanany
@canany('Cliente')
    <div class="card" style="background-color: #341c48;">
        <div class="card-header">
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-7 col-sm-7 col-7">
                                <h6>{{$data->total()}} productos encontrados <br>
                                    Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} <br>Productos por página
                                    {{($data->total()==0) ? '0' : $data->perPage()}}</h6>
                            </div>
                        </div>

                        <div class="row">
                            @foreach($data as $row)
                                <div class="col-6 col-lg-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3>{{$row->nombre}}</h3>
                                            <label style="margin-bottom: 0;"><h6 style="margin-bottom: 0;">{{$row->descripcion}}</h6></label>

                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <img src="{{URL::asset('imagenes/producto').'/'.$row->imagen}}"
                                                     style="width: 100%; margin: auto">
                                            </div>
                                            <div class="col-lg-12">
                                                <h5 style="margin-bottom: 0;padding-top: .5rem">Precio: ${{$row->precioPublico}}</h5>
                                                <h5 style="margin-bottom: 0">Cantidad disponible: {{$row->cantidadDisponible}}</h5>
                                            </div>
                                        </div>
                                        <div class="card-footer" style="text-align: center">
                                            <a type="button" class="btn-success" href="{{route('carrito.show', $row->id)}}" style="background-color: #FFC40A; border-color:#FFC40A;color: #341C48; font-weight: 900; padding: 10px; border-radius: .5rem">Ver detalles</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{ $data->setPath(route('carrito.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endcanany
@endsection

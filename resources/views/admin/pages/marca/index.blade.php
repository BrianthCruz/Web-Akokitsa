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
                <h1 style="color: #341C48" class="m-0">Marca</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Marca</li>
                    <li style="color: #341C48" class="breadcrumb-item">Principal</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card" style="background-color: #341c48;">
        <div class="card-header">
            <ul style="text-align: end; margin:0;">
                <a type="button" style="background-color: #FFC40A; border-color:#FFC40A;color: #341C48; font-weight: 900" href="{{route('marca.create')}}" class="btn btn-primary"
                   title="Crear un nuevo registro">
                    <i style="margin-right: 5px;" class="fa fa-plus">
                        </i>Nueva marca</a>
            </ul>
        </div>
        <div class="card-body" style="padding-top: 0">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-5 col-sm-5 col-12">
                                <h6>{{$data->total()}} marcas encontradas <br>
                                    Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} <br>Marca por página
                                    {{($data->total()==0) ? '0' : $data->perPage()}}</h6>
                            </div>
                            <div class="col-lg-7 col-sm-7 col-12">
                                <form action="{{route('user.index')}}" method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" value="{{($search)}}"
                                               placeholder="Buscar">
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
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td>{{$row->nombre}}</td>
                                    <td>{{$row->descripcion}}</td>
                                    <td>
                                        <a style="margin-bottom: .5rem;margin-top: .5rem"class="btn btn-success iconb" href="{{route('marca.show',$row->id)}}"
                                           title="Mostrar marca"><i class="fas fa-solid fa-eye"></i></a>
                                        <a style="margin-bottom: .5rem;margin-top: .5rem"class="btn btn-warning iconb" href="{{route('marca.edit',$row->id)}}"
                                           title="Mostrar marca a editar"><i class="fas fa-solid fa-pen"></i></a>
                                        <a style="margin-bottom: .5rem;margin-top: .5rem"class="btn btn-danger iconb" href="{{route('marca.delete',$row->id)}}"
                                           title="Eliminar marca"><i class="fas fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $data->setPath(route('marca.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

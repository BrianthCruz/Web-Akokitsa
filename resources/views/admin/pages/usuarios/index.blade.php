@extends('admin.layout.principal')
@section('encabezado')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 style="color: #341C48" class="m-0">Usuarios</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Usuarios</li>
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
                <a type="button" style="background-color: #FFC40A; border-color:#FFC40A;color: #341C48; font-weight: 900" href="{{route('user.create')}}" class="btn btn-primary" title="Crear un nuevo registro">
                    <i style="margin-right: 5px;" class="fa fa-user-plus"></i>Nuevo Registro</a>
            </ul>
        </div>
        <div class="card-body" style="padding-top: 0">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12" >
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-5 col-sm-5 col-12">
                                <h6>{{$data->total()}} registros encontrados <br>
                                    Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} <br>Registros por página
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
                                <th>Fecha</th>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td>{{date_format(date_create($row->created_at), 'd/M/Y H:i')}}</td>
                                    <td>{{($row->name)}}</td>
                                    <td>{{($row->email)}}</td>
                                    <td>{{$row->getRoleNames()[0]}}
                                    </td>
                                    <td><a class="btn btn-primary" style="margin-bottom: .5rem;margin-top: .5rem" href="{{route('user.show',$row->id)}}" title="Mostrar usuario"><i class="fa fa-solid fa-eye"></i></a>
                                        <a class="btn btn-warning" style="margin-bottom: .5rem;margin-top: .5rem" href="{{route('user.edit',$row->id)}}" title="Mostar usuario a editar"><i class="fas fa-solid fa-pen"></i></a></td>
                                </tr>
                              @endforeach
                            </tbody>
                        </table>
                        {{ $data->setPath(route('user.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4')}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

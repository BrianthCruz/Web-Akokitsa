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
                <h1  class="m-0" style="color: #341C48">Perfil</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Usuario {{($user->name)}}</li>
                    <li style="color: #341C48" class="breadcrumb-item">Mostrar Perfil</li>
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
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Fecha de registro</th>
                            </tr>
                            <td>{{($user->name)}}</td>
                            <td>{{($user->email)}}</td>
                            <td>{{$user->created_at->format('d-m-Y')}}</td>
                            </tr>
                            </thead>
                        </table>
                        <a class="btn btn-secondary" title="Volver" href="{{route('home')}}" style="background-color: #FFC40A">
                            <i class="fas fa-solid fa-arrow-circle-left"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

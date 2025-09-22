@extends('admin.layout.principal')
@section('encabezado')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 style="color: #341C48" class="m-0">Editar usuario</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Usuarios</li>
                    <li style="color: #341C48" class="breadcrumb-item">Editar registro</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card" style="background-color: #341c48;">
        <div class="card-header">
        </div>
        <div class="card-body">
            <div class="row">

                {!!Form::model($user, ['route' => ['user.update', $user->id], 'method'=>'put']) !!}

                <div class="col-lg-12 col-sm-12 col-12">
                    <fieldset>
                        <legend>Datos personales</legend>
                        <div class="row">
                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTTextOnly('nombre', 'Nombre del usuario', 'Nombre del usuario a registrar', $user->persona->nombre, $errors, 40, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTTextOnly('pApellido', 'Primer apellido del usuario', 'Primer apellido del usuario a registrar', $user->persona->primerApellido, $errors, 30, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTTextOnly('sApellido', 'Segundo apellido del usuario', 'Segundo apellido del usuario a registrar',  $user->persona->segundoApellido, $errors, 30, false) !!} <!-- Este campo debe ser opcional por eso el valor es false -->
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTEmail('email', 'Correo electrónico', 'Correo electrónico del usuario a registrar', null, $errors, 50, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTList('rol', 'Tipo de usuario', 'Permisos para acceder al sistema', $roles, null , $errors, true) !!}
                            </div>
                        </div>

                        <div class="row" style="float: right;">
                            <a style="margin: 1rem; background-color: #FFC40A;" type="button" href="{{route('user.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fa fa-arrow-left"></i></a>
                            <button style="margin: 1rem;" type="submit" class="btn btn-success" title="Registrar usuario"><i class="fas fa-solid fa-check-circle"></i></button>
                        </div>
                    </fieldset>
                </div>
                {!!Form::close() !!}
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{asset('js/validatorFields.js')}}"></script>
@endsection()

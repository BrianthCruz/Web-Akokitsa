@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        @media (max-width:600px) {
            .imgLogin {
                background: url(../assets/img/login.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
            }
        }
        @media (min-width:601px){
            .imgLogin {
                background: url(../assets/img/login2.png) center center no-repeat !important;
                background-size: contain !important;
                height: 250px;
            }
        }
    </style>

@section('contenido')
{{--    <div class="container" style="margin-top: 2.5rem">--}}
{{--        <div class="row justify-content-center">--}}
{{--            <div class="col-md-8">--}}
{{--                <div class="card">--}}
{{--                    <div style="text-align: center; color:#FFFFFF; background-color:#39004A" class="card-header"><h3 style="color: #FFFFFF">{{ __('Ingresar') }}</h3></div>--}}

{{--                    <div class="card-body">--}}
{{--                        <form method="POST" action="{{ route('login') }}">--}}
{{--                            @csrf--}}

{{--                            <div class="row mb-3">--}}
{{--                                <label style="color:#39004A; font-size: 18px" for="email" class="col-md-4 col-form-label text-md-end" >{{ __('Correo electrónico') }}</label>--}}

{{--                                <div class="col-md-6">--}}
{{--                                    <input id="email" type="email" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');" class="form-control @error('email') is-invalid @enderror"--}}
{{--                                           name="email" value="{{ old('email') }}" required autofocus>--}}

{{--                                    @error('email')--}}
{{--                                    <span class="invalid-feedback" role="alert">--}}
{{--                                        <strong>{{ 'Correo o contraseña incorrectos' }}</strong>--}}
{{--                                    </span>--}}
{{--                                    @enderror--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row mb-3">--}}
{{--                                <label style="color:#39004A; font-size: 18px" for="password" class="col-md-4 col-form-label text-md-end">{{ __('Contraseña') }}</label>--}}

{{--                                <div class="col-md-6">--}}
{{--                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">--}}

{{--                                    @error('password')--}}
{{--                                    <span class="invalid-feedback" role="alert">--}}
{{--                                        <strong>{{ 'Contraseña incorrecta' }}</strong>--}}
{{--                                    </span>--}}
{{--                                    @enderror--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row mb-0">--}}
{{--                                <div class="col-md-8 offset-md-4">--}}
{{--                                    <button type="submit" class="btn btn-primary1">--}}
{{--                                        {{ __('Acceder') }}--}}
{{--                                    </button>--}}
{{--                                    <a type="buttom" class="btn btn-primary2" href="{{route('register')}}">Registrar nuevo</a>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </form>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div class="container" style="margin-top: 2.5rem;">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card" style="border-radius: 3rem;" >
                    <div style="border-radius: 3rem 3rem 0 0;text-align: center; color:#FFFFFF; background-color:#39004A" class="card-header"><h3 style="color: #FFFFFF">{{ __('Ingresar') }}</h3></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                        <div class="row">
                            <div class="col-5 col-sm-4 col-lg-6 imgLogin" style="display: flex; justify-content: center; align-items: center">
{{--                                <img class="imgL" src="{{asset("assets/img/login2.png")}}" alt="" style="height: 70%; width: 100%;">--}}
                            </div>
                            <div class="col-7 col-sm-8 col-lg-6">
                                <div class="row mb-3">
                                    <label style="color:#39004A; font-size: 18px" for="email" class="col-lg-10 col-form-label" >{{ __('Correo electrónico') }}</label>

                                    <div class="col-lg-10">
                                        <input id="email" type="email" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');" class="form-control @error('email') is-invalid @enderror"
                                               name="email" value="{{ old('email') }}" required autofocus>

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ 'Correo o contraseña incorrectos' }}</strong>
                                    </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label style="color:#39004A; font-size: 18px" for="password" class="col-lg-10 col-form-label ">{{ __('Contraseña') }}</label>

                                    <div class="col-lg-10">
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ 'Contraseña incorrecta' }}</strong>
                                    </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary1" style="margin-top: .5rem">
                                            {{ __('Acceder') }}
                                        </button>
                                        <a type="buttom" class="btn btn-primary2" href="{{route('register')}}" style="margin-top: .5rem">Registrar nuevo</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


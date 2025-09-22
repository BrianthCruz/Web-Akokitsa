@extends('sitio.layout.principal')

@section('contenido')
<div class="container" style="margin-top: 2.5rem">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" style="border-radius: 3rem">
                <div style="text-align: center;background-color:#39004A;border-radius: 3rem 3rem 0 0" class="card-header"><h3 style="color:#FFFFFF">Registrarse</h3></div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label style="color:#39004A; font-size: 18px" for="name" class="col-md-4 col-form-label text-md-end">Nombre(s)</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus oninput="this.value = this.value.replace(/[^a-zA-ZáÁéÉíÍóÓúÚñÑ\s]/g, '');">

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label style="color:#39004A; font-size: 18px" for="ape1" class="col-md-4 col-form-label text-md-end">Primer apellido</label>

                            <div class="col-md-6">
                                <input id="ape1" type="text" class="form-control @error('ape1') is-invalid @enderror" name="ape1" value="{{ old('ape1') }}" required autocomplete="ape1" oninput="this.value = this.value.replace(/[^a-zA-ZáÁéÉíÍóÓúÚñÑ\s]/g, '');">

                                @error('ape1')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label style="color:#39004A; font-size: 18px" for="ape2" class="col-md-4 col-form-label text-md-end">Segundo apellido</label>

                            <div class="col-md-6">
                                <input id="ape2" type="text" class="form-control @error('ape2') is-invalid @enderror" name="ape2" value="{{ old('ape2') }}" oninput="this.value = this.value.replace(/[^a-zA-ZáÁéÉíÍóÓúÚñÑ\s]/g, '');">

                                @error('ape2')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label style="color:#39004A; font-size: 18px"for="email" class="col-md-4 col-form-label text-md-end">{{ __('Correo electrónico') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label style="color:#39004A; font-size: 18px"for="password" class="col-md-4 col-form-label text-md-end">{{ __('Contraseña') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ 'La contraseña debe contener al menos 8 caracteres y deben coincidir' }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label style="color:#39004A; font-size: 18px"for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirmar Contraseña') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                            @error('password-confirm')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ 'Las contraseñas no coinciden' }}</strong>
                                    </span>
                            @enderror
                        </div>

                        <div class="row" style="display: flex; justify-content: center; align-items: center">
                            <div class="col-lg-10">
                            <p>Al hacer clic en Registrarse, aceptas y reconoces que se aplica nuestro
                                <a href="{{route('sitio.politicas')}}" target="_blank">Aviso de privacidad</a>.</p>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary1">
                                    {{ __('Registrarse') }}
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

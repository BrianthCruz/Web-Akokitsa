@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        @media (max-width:600px) {
            .page-header {
                background: url(../assets/img/contatel1.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
            }
        }
        @media (min-width:601px){
            .page-header {
                background: url(../assets/img/contacom2.png) center center no-repeat !important;
                background-size: cover !important;
                height: 290px;
            }
        }
    </style>

@section('contenido')

    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible;
    animation-delay: 0.1s;animation-name: fadeIn;">
        <div class="container text-center py-5">
            <nav aria-label="breadcrumb animated slideInDown">
            </nav>
        </div>
    </div>
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="news2 col-lg-12 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp; background-color: #7FB2D9;">
                    <div class="row g-4 align-items-center">
                        <div style="text-align: center" class="container1 news1 col-lg-6 col-sm-6">
                            <h2>¿Quieres recibir novedades y ofertas únicas de akokitsa?</h2>
                            <p class="news" style="color: #FFFFFF">Estamos para ayudarte e impulsar tu emprendimiento
                                ingresa tu correo para recibir ofertas exclusivas</p>
                            <div class="container1 position-relative mx-auto" style="max-width: 400px">
                                <form action="{{ route('registrar.correo') }}" method="post">
                                    @csrf
                                <input class="form-control w-100 py-3 ps-4 pe-5" type="email" name="email" id="email" placeholder="Correo electrónico" required>
                                    @error('email')
                                    <div style="color: #FFFFFF; margin-top: 1rem">{{ 'Ese correo ya esta registrado' }}</div>
                                    @enderror
                                    @if (session('success'))
                                       <div style="color: #FFFFFF; margin-top: 1rem">{{ session('success') }}</div>
                                    @endif
                                <button type="submit" class="btn btn-primary2 py-2 position-absolute top-0 end-0 mt-2 me-2">
                                    akokitsate
                                </button>
                                </form>
                            </div>
                        </div>
                        <div style="color: #fff;font-size: 19px;" class="pd pd2 col-sm-6 col-sm-6b">
                            <h3 class="mb-0">akokitsa</h3>
                            <p>Diseño & Desarrollo Web</p>
                            <h5>Detalles de contacto</h5>
                            <p>
                                Puedes comunicarte con nosotros:
                            </p>
                            <p class="mb-0"><i style="margin-right: .5rem" class="fa fa-phone"></i>+51 271-264-7332</p>
                            <p class="mb-0"><i style="margin-right: .5rem" class="far fa-envelope"></i>contacto@akokitsa.utcv-tievnd.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="position-relative h-100">
                        <iframe class="position-relative w-100 h-100" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1059.9042768908262!2d-96.70471148364231!3d18.79506399186903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85c4e510dcba984b%3A0x786682af2917773!2sUniversidad%20Tecnol%C3%B3gica%20del%20Centro%20de%20Veracruz%20(UTCV)!5e0!3m2!1ses!2smx!4v1689840739727!5m2!1ses!2smx" style="min-height: 450px; border: 0" allowfullscreen="" aria-hidden="false" tabindex="0" frameborder="0"></iframe>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary1 ps-4 mb-5">
                        <h1 class="display-6 mb-0">
                            Contáctanos
                        </h1>
                    </div>
                    <p class="mb-4">
                        Tu opinión es muy importante para nosotros, si tienes alguna pregunta o comentario
                        puedes contactarnos a través de este formulario y te responderemos lo antes posible
                    </p>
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
            {!! Form::open(['route'=> 'sendmessage', 'method' => 'post']) !!}
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" name="nombre" id="nombre" placeholder="Your Name" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                                    <label for="nombre">Nombre completo</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" name="telefono" id="telefono" placeholder="Your telefeno" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    <label for="telefono">Teléfono</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control border-0 bg-light" name="email" id="email" placeholder="Your Email" list="estados" oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');">
                                    <label for="email">Correo electrónico</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea type="text" class="form-control border-0 bg-light" name="mensaje" placeholder="Leave a message here" id="mensaje" style="height: 150px"></textarea>
                                    <label for="mensaje">Mensaje</label>
                                </div>
                            </div>
                            <div class="row" style="display: flex; justify-content: center; align-items: center; margin-top: .5rem">
                                <div class="col-lg-10">
                                    <p style="margin-bottom: 0">Al hacer clic en Enviar mensaje, aceptas y reconoces que se aplica nuestro
                                        <a href="{{route('sitio.politicas')}}" target=_blank >Aviso de privacidad</a>.</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary2 py-3 px-5" type="submit">
                                    Enviar mensaje
                                </button>
                            </div>

                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

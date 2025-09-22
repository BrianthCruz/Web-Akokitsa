@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        @media (max-width:600px) {
            .page-header {
                background: url(../assets/img/conotel.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
            }
        }
        @media (min-width:601px){
            .page-header {
                background: url(../assets/img/conocom.png) center center no-repeat !important;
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
    <div class="container-xxl py-5" style="padding-bottom: 0!important;">
        <div class="container">
            <div class="container" style="display: flex;justify-content: center;align-items: center;">
                <img class="imgConoce" src="{{asset("assets/img/Nosotros.png")}}" alt="" style="width: 60%; height: 60%">
            </div>
            <div class="row g-4 wow fadeInUp" data-wow-delay="0.1s" style="padding-top: 3rem;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="col-lg-4">
                    <div style="display: flex;justify-content: center;align-items: center;">
                        <img src="{{asset("assets/img/mision.png")}}" alt="" style="width: 150px; height: 150px;padding-bottom: 1rem">
                    </div>
                    <div class="ps-4 mb-5 text-center">
                        <h1 class="display-6 mb-0">
                            Misión
                        </h1>
                    </div>
                    <p style="text-align: center;">
                        Akokitsa es una empresa que ofrece servicios de calidad satisfaciendo al cliente,
                        generando ideas para la solución de problemas en el entorno web. Nos especializamos
                        en la creatividad del uso de las tecnologías generando bienes y servicios al cliente.
                    </p>
                </div>

                <div class="col-lg-4">
                    <div style="display: flex;justify-content: center;align-items: center;">
                        <img src="{{asset("assets/img/vision.png")}}" alt="" style="width: 150px; height: 150px;padding-bottom: 1rem">
                    </div>
                    <div class="ps-4 mb-5 text-center">
                        <h1 class="display-6 mb-0">
                            Visión
                        </h1>
                    </div>
                    <p class="text-center">
                        Ser una empresa reconocida a nivel local tomando en cuenta las experiencias y
                        expectativas de nuestros clientes, y dando a conocer el profesionalismo y calidad con la que cuenta.
                    </p>
                </div>

                <div class="col-lg-4">
                    <div style="display: flex;justify-content: center;align-items: center;">
                        <img src="{{asset("assets/img/objetivo.png")}}" alt="" style="width: 150px; height: 160px; padding-bottom: 1rem">
                    </div>
                    <div class="ps-4 mb-5 text-center">
                        <h1 class="display-6 mb-0">
                            Objetivo
                        </h1>
                    </div>
                    <p class="text-center">
                        Fortalecer la Identidad de marca la cual refleja los valores, la visión y
                        personalidad de la empresa con lo cual permitirá que la empresa sea reconocida ante la audiencia. </p>
                </div>
            </div>
        </div>
    </div>
  <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h6 class="text-body text-uppercase mb-2">Nuestro equipo</h6>
                        <h1 class="display-6 mb-0">Trabajadores expertos</h1>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;display: flex; flex-direction: column; align-items: center;">
                    <div class="team-item position-relative">
                        <img class="img-fluid" src="{{asset('assets/img/individualRan.png')}}" alt="">
                        <div class="team-text bg-white" style="padding: 1rem; bottom: 0">
                            <h5 style="color: #39004A; font-size:1rem">Irán Michelle Niño Reyes</h5>
                            <span style="color:#FFFFFF">Dpto. de Diseño Digital</span>
                        </div>
                    </div>
                    <a style="margin-top: .5rem;" target="_blank" class="btn btn-primary1 small" href="https://drive.google.com/file/d/1KBlL6ys99W-D2quZwUjBDRliCer-s6Wi/view?usp=sharing">Portafolio digital<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="team-item position-relative">
                        <img class="img-fluid" src="{{asset('assets/img/individualSara.png')}}" alt="">
                        <div class="team-text bg-white" style="padding: 1rem; bottom: 0">
                            <h5 style="color: #39004A;font-size:1rem">Perla Sarahi Tinoco Lemus</h5>
                            <span style="color:#FFFFFF">Dpto. de Marketing Digital</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;display: flex; flex-direction: column; align-items: center;">
                    <div class="team-item position-relative">
                        <img class="img-fluid" src="{{asset('assets/img/individualDani.png')}}" alt="">
                        <div class="team-text bg-white" style="padding: 1rem; bottom: 0">
                            <h5 style="color: #39004A;font-size:1rem">Daniela Bermejo Álvarez</h5>
                            <span style="color:#FFFFFF">Dpto. de Diseño Digital</span>
                        </div>
                    </div>
                    <a style="margin-top: .5rem;" target="_blank" class="btn btn-primary1 small" href="https://drive.google.com/file/d/1xim6QGdpEeKqED514sYBqFj9W3RgVFvV/view?usp=sharing">Portafolio digital<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="display: flex; flex-direction: column; align-items: center;visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="team-item position-relative">
                        <img class="img-fluid" src="{{asset('assets/img/individualBrian.png')}}" alt="">
                        <div class="team-text bg-white" style="padding: 1rem; bottom: 0">
                            <h5 style="color: #39004A;font-size:1rem">Brian Anthony Cruz</h5>
                            <span style="color:#FFFFFF">Dpto. de Desarrollo Web</span>
                        </div>
                    </div>
                    <a style="margin-top: .5rem;" target="_blank" class="btn btn-primary1 small" href="https://drive.google.com/file/d/1Z63WaQEIbBYpfYsM1W9iSBFq0mEm4dU2/view?usp=sharing">Portafolio digital<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="team-item position-relative">
                        <img class="img-fluid" src="{{asset('assets/img/individualBra.png')}}" alt="">
                        <div class="team-text bg-white" style="padding: 1rem; bottom: 0">
                            <h5 style="color: #39004A;font-size:1rem">Ibrahim Fernández García</h5>
                            <span style="color:#FFFFFF">Dpto. de Diseño Digital</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="team-item position-relative">
                        <img class="img-fluid" src="{{asset('assets/img/indivudialSaac.png')}}" alt="">
                        <div class="team-text bg-white" style="padding: 1rem; bottom: 0">
                            <h5 style="color: #39004A;font-size:1rem">Isaac García Gonzalez</h5>
                            <span style="color:#FFFFFF">Dpto. de Modelado 3D</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

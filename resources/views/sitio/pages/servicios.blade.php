@extends('sitio.layout.principal')

@section('custom_css')
    <style>
        @media (max-width:600px) {
            .page-header {
                background: url(../assets/img/tel22.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
            }
        }
        @media (min-width:601px){
            .page-header {
                background: url(../assets/img/servicioscompu1.png) center center no-repeat !important;
                background-size: cover !important;
                height: 290px;
            }
        }
    </style>

@section('contenido')
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible;
    animation-delay: 0.1s;animation-name: fadeIn;">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white  slideInDown mb-4"></h1>
            <nav aria-label="breadcrumb animated slideInDown">
            </nav>
        </div>
    </div>
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h6 class="text-body text-uppercase mb-2">Conoce nuestros paquetes</h6>
                        <h1 class="display-6 mb-0">
                            Diseño y Desarrollo Web
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div style="border-radius: 0rem 0rem 3rem 3rem!important;" class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="width: 250px;height: 250px"class="img-fluid" src="{{asset('assets/img/jade.png')}}" alt="">
                        <div class="service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Paquete JADE</h5>
                            <p>
                                Adquiere este paquete y empieza por proporcionarle un buen servicio a tu nuevo negocio o emprendimiento, ¡No esperes más y disfruta de los beneficios para un buen comienzo!
                            </p>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Branding</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Creación o rediseño de logo</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>2 Diseños de aplicativos digitales (tarjetas de presentación, folletos, carteles etc.)</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Diseño de foto de perfil y portada de redes sociales</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Paquetes de 8 publicaciones sugeridas</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-times"></i>Manual de marca</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-times"></i>Análisis de mercado</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-times"></i>Diseño web</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-times"></i>Desarrollo web</ul>
                            <h5>$10,000.00</h5>
                            <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div style="border-radius: 0rem 0rem 3rem 3rem!important;" class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="width: 250px;height: 250px"class="img-fluid" src="{{asset('assets/img/obsidiana.png')}}" alt="">
                        <div class="service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Paquete OBSIDIANA</h5>
                            <p>
                                ¿Deseas darle a tu empresa un giro?, no lo pienses más el paquete obsidiana incluye una combinación de
                                servicios estratégicos y avanzados para impulsar tu crecimiento, dale un buen futuro a tu negocio.</p>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Branding</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Creación o rediseño de logo</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>5 Diseños de aplicativos digitales (tarjetas de presentación, folletos, carteles etc.)</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Diseño de foto de perfil y portada de redes sociales</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Paquetes de 15 publicaciones sugeridas</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Manual de marca</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Análisis de mercado</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-times"></i>Diseño web</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-times"></i>Desarrollo web</ul>
                            <h5>$20,000.00</h5>
                            <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div style="border-radius: 0rem 0rem 3rem 3rem!important;" class="imgcentrar service-item bg-light overflow-hidden h-100">
                       <img style="width: 250px;height: 250px" class="img-fluid" src="{{asset('assets/img/onix.png')}}" alt="">
                        <div class="service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Paquete ÓNIX</h5>
                            <p>
                                El éxito es aquel que toda empresa desea alcanzar, permite que el paquete Ónix personalice tu negocio
                                y tenga un nuevo nivel de crecimiento en el mundo digital.</p>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Creación o rediseño de logo</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>8 Diseños de aplicativos digitales (tarjetas de presentación, folletos, carteles etc.)</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Diseño de foto de perfil y portada de redes sociales</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Paquetes de 25 publicaciones sugeridas</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Manual de marca</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Análisis de mercado</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Diseño web</ul>
                            <ul style="text-align: start"><i style="margin-right:.5rem" class="fa fa-check"></i>Desarrollo web</ul>
                            <h5 class="paddi">$40,000.00</h5>
                            <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <style>
            @media (max-width:600px) {
                .page-header2 {
                    background:url(../assets/img/servtel.png) center center no-repeat !important;
                    background-size: cover !important;
                    height: 320px;
                }
            }
            @media (min-width:601px){
                .page-header2 {
                    background: url(../assets/img/serviciosind.png) center center no-repeat !important;
                    background-size: cover !important;
                    height: 290px;
                }
            }
        </style>
    <div class="container-fluid page-header2 py-5 mb-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible;
    animation-delay: 0.1s;animation-name: fadeIn;">
        <div class="container text-center py-5">
            <nav aria-label="breadcrumb animated slideInDown">
            </nav>
        </div>
    </div>
    </div>
    <div class="container-xxl py-5">
        <div class="container">
            <div style="background-color: #ffc40a;" class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin:1rem;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h1 class="display-6 mb-0">
                            Diseño digital
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/animacion.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Animación</h5>
                            <p>
                                Transformamos tus ideas a movimientos, dándole vida a tu negocio.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/banners.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Diseño de banners</h5>
                            <p>
                                Haz que tus mensajes brillen con unos banners de impacto e innovadores.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/dise_logo.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Diseño de logo</h5>
                            <p>
                                No solo te proporcionamos un logo atractivo, si no también que refleje su
                                identidad y valores de tu marca.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 110px" class="img-fluid" src="{{asset('assets/img/marca.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Manual de identidad</h5>
                            <p>
                                Si deseas tener una conexión esencial con tu audiencia un manual de marca
                                asegurara todos tus aspectos y la comunicación con tus clientes.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/contenido.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Publicaciones</h5>
                            <p>
                                Nuestras herramientas de diseño harán publicaciones creativas y profesionales.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/sticker.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Diseño de stickers</h5>
                            <p>
                                Expresa tu estilo y personalidad como también decora tus
                                redes sociales con exclusivos stickers.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="centrar col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h2 style="text-align: center">¿Te interesa algún servicio?</h2>
                    <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
            </div>
           </div>
        </div>
    </div>
    <div style="padding-top: 2rem!important;" class="container-xxl py-5">
        <div class="container">
            <div style="background-color: #ffc40a;" class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin:1rem ;maivisibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h1 class="display-6 mb-0">
                           Mercadotecnia
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/estrategia.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Estrategia</h5>
                            <p>
                                Impulsa tu negocio al éxito con nuestras estrategias de marketing
                                de alto impacto
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px"class="img-fluid" src="{{asset('assets/img/mercado.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Estudio del mercado</h5>
                            <p>
                                Mejora tu negocio con la ventaja
                                de subir de nivel y sobresalir en el comportamiento del consumidor y la competencia de tu industria.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px"class="img-fluid" src="{{asset('assets/img/planificacion.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Planificación de publicaciones</h5>
                            <p>
                                La clave del éxito está en confiar en nuestro servicio para
                                mantener tu marca con una planificación avanzada y adaptada a tus necesidades.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/publi1.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Publicidad</h5>
                            <p>
                                Convierte espectadores en clientes llevando tu mensaje a la audiencia adecuada.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="centrar col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h2 style="text-align: center">¿Te interesa algún servicio?</h2>
                    <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
             </div>
            </div>
    </div>
    <div class="container-xxl py-5">
        <div class="container">
            <div style="background-color: #ffc40a;"class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin:1rem;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h1 class="display-6 mb-0">
                            Desarrollo web
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 110px" class="img-fluid" src="{{asset('assets/img/dominio.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Asignación de dominio</h5>
                            <p>
                                No pierdas el tiempo y permítenos ayudarte a encontrar tu dominio.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem; height: 100px" class="img-fluid" src="{{asset('assets/img/dise.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Diseño</h5>
                            <p>
                                Akokitsa te recomienda el ingenio de diseño web, creatividad y calidad no faltara en página web.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/maquetacion.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Maquetación</h5>
                            <p>
                                Nuestra maquetación personalizada transformará tus ideas será elegante y profesional.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem; height: 100px" class="img-fluid" src="{{asset('assets/img/web.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Página web</h5>
                            <p>
                                Contáctanos y haz realidad tu sueño digital que impulsara el crecimiento al éxito de tu negocio.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="centrar col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h2 style="text-align: center">¿Te interesa algún servicio?</h2>
                    <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div style="padding-top: 2rem!important;" class="container-xxl py-5">
        <div class="container">
            <div style="background-color: #ffc40a;" class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin:1rem ;maivisibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h1 class="display-6 mb-0">
                            Servicios 3D
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem; height: 100px" class="img-fluid" src="{{asset('assets/img/iconoModelado.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Modelado 3D</h5>
                            <p>
                                Dale un toque innovador a tu página o redes sociales agregando modelos 3D.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px" class="img-fluid" src="{{asset('assets/img/IconoAnimacion.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Animación 3D</h5>
                            <p>
                                Dale vida a tus modelos y trasmite historias y emociones a través de ellos, tus clientes quedarán fascinados.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 100px; height: 100px"class="img-fluid" src="{{asset('assets/img/IconoRA.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Realidad aumentada</h5>
                            <p>
                                Akokitsa te motiva a que comiences a crear nuevas experiencias con tus clientes y darles motivos para recomendarte.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="imgcentrar service-item bg-light overflow-hidden h-100">
                        <img style="padding:1rem;width: 150px; height: 100px"class="img-fluid" src="{{asset('assets/img/IconoVR.png')}}" alt="">
                        <div class="rb h5a service-text position-relative text-center h-100 p-4">
                            <h5 class="mb-3">Realidad virtual</h5>
                            <p>
                                Dale un giro a la experiencia que tus clientes reciben y sumérgelos en la realidad virtual, será un impulso positivo para tu marca.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="centrar col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h2 style="text-align: center">¿Te interesa algún servicio?</h2>
                    <a style="font-size: 25px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Akokitsate aquí<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
            </div>
        </div>
    </div>

@endsection


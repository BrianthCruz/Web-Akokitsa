@extends('sitio.layout.principal')

@section('contenido')

    <div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn;">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item">
                    <picture>
                        <source srcset="{{asset('assets/img/bannerda.png')}}" media="(max-width: 600px)">
                        <source srcset="{{asset('assets/img/banner2.png')}}" media="(max-width: 1500px)">
                        <source srcset="{{asset('assets/img/banner2.png')}}">
                        <img class="w-100" src="{{asset('assets/img/bannerda.png')}}" alt="Image">
                    </picture>
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-12 col-lg-10">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item active">
                    <picture>
                        <source srcset="{{asset('assets/img/bannerda1.png')}}" media="(max-width: 600px)">
                        <source srcset="{{asset('assets/img/bannerinicio.png')}}" media="(max-width: 1500px)">
                        <source srcset="{{asset('assets/img/bannerinicio.png')}}">
                        <img class="w-100" src="{{asset('assets/img/bannerda1.png')}}" alt="Image">
                    </picture>
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-12 col-lg-10">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <div class="container-xxl">
        <div class="container">
            <div class="row g-5 align-items-end mb-5" style="margin-top: 1rem">
                <div class="pdi col-lg-6 text-lg-end wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <video style="width:100%; height: 350px" autoplay muted loop>
                        <source src="{{asset('assets/img/promo.mp4')}}" type="video/mp4">
                    </video>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin: auto 0 auto;;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary1 ps-4">
                        <h6 class="text-body text-uppercase mb-2">Akokitsate</h6>
                        <h1 class="display-6 mb-0">
                            Aprovecha esta oferta única
                        </h1>
                    </div>
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="text-align: center;width: 100%!important; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <p style="margin-top: 1rem" class="mb-4">
                            Obtén un 30 % de descuento aplicando nuestro código AKOKITSA
                        </p>
                        <a class="btn btn-primary1" style="font-size: 25px" target="_blank" href="https://wa.me/message/J5NZETF6LZQ2K1">¡akokitsate aquí!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;display: flex; justify-content: center; align-items: center">
                    <img src="{{asset('assets/img/inicioQ.png')}}" alt="" style="width: 400px;height: 450px;">
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="h-100">
                        <div class="border-start border-5 border-primary1 ps-4 mb-5 wow fadeInUp" data-wow-delay="0.5s">
                            <h1 class="display-6 mb-0">
                                ¿Quienes somos?
                            </h1>
                        </div>
                        <p>
                            Somos una empresa enfocada al diseño y desarrollo web. Nos dedicamos a encontrar tu identidad de marca
                            y gestionar diversas estrategias de marketing.
                        </p>
                        <p>
                            Destacamos por nuestro compromiso, creatividad, profesionalismo, atención al cliente y
                            calidad en nuestro trabajo. Te invitamos a contactarnos para que explores nuevas alternativas para el
                            diseño de tu negocio.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl">
        <div class="container">
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin: auto 0 auto;padding-top: 1rem; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary1 ps-4">
                        <h1 class="display-6 mb-0">
                            Tu marca merece ser
                        </h1>
                        <h1 class="display-6 mb-0">
                            <span style="color:#FFC40A;">a</span>kokitsada.
                        </h1>
                    </div>
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="width: 100%!important; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <p style="margin-top: 1rem" class="mb-4">
                            Nosotros te ofrecemos los servicios juntos que tu marca necesita para llegar a la cima del éxito
                        </p>
                    </div>
                </div>
                <div class="pdi col-lg-6 text-lg-end wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <img src="{{asset('assets/img/imgServicios.png')}}" style="width:100%; height: 100%">
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl" style="padding-top: 2.5rem">
        <div class="container">
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary1 ps-4">
                        <h1 class="display-6 mb-0">
                            ¿Cómo armar tu paquete?
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-5 align-items-end mb-5 paquete" style="background-color: #FDA12B; margin-top: auto;padding-bottom: 1.5rem">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s" style="margin: auto 0 auto;;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="width: 100%!important;color: #FFFFFF;font-size: 22px; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <p style="margin-top: 1rem" class="mb-4">
                            1. Dirigete a la pestaña de servicios.
                        </p>
                        <p style="margin-top: 1rem" class="mb-4">
                            2. Lee con atención todos los servicios que le ofrecemos.
                        </p>
                        <p style="margin-top: 1rem" class="mb-4">
                           3. Una vez elegido los adecuados para ti, de click en el botón ¨Akokitsate ya¨.
                        </p>
                        <p style="margin-top: 1rem" class="mb-4">
                            4. Manda un mensaje con todos los servicios elegidos y tu paquete sera cotizado.
                        </p>
                    </div>
                </div>
                <div class="pdi col-lg-5 text-lg-end wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <img src="{{asset('assets/img/paquete2.png')}}" style="width:100%; height: 100%">
                        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="text-align: center;width: 100%!important; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                            <a class="btn btn-primary1" style="font-size: 25px" target="_blank" href="https://wa.me/message/J5NZETF6LZQ2K1">Servicios</a>
                        </div>
                </div>
            </div>
        </div>
    </div>

{{--    <div class="container-xxl py-5">--}}
{{--        <div class="container">--}}
{{--            <div class="row g-5">--}}
{{--                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin-top: 0!important;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">--}}
{{--                    <div class="border-start border-5 border-primary1 ps-4 mb-5">--}}
{{--                        <h3 class="mb-0">--}}
{{--                            Desarrollo web--}}
{{--                        </h3>--}}
{{--                    </div>--}}
{{--                    <p class="mb-4">--}}
{{--                        Nuestro equipo de expertos en desarrollo web combina creatividad y habilidades técnicas para diseñar--}}
{{--                        soluciones digitales a medida que reflejen la esencia de tu marca.--}}
{{--                        Desde sitios web atractivos y funcionales hasta aplicaciones interactivas y de alto rendimiento,--}}
{{--                        estamos preparados para hacer realidad tus ideas y metas en Internet.--}}
{{--                    </p>--}}
{{--                    <div class="border-start border-5 border-primary1 ps-4 mb-5">--}}
{{--                        <h3 class="mb-0">--}}
{{--                            Branding--}}
{{--                        </h3>--}}
{{--                    </div>--}}
{{--                    <p class="mb-4">--}}
{{--                        Desde la elección de colores, tipografía y elementos visuales hasta la creación de contenido--}}
{{--                        significativo y estratégico, nuestro enfoque en el branding te permitirá destacar en--}}
{{--                        el mercado y fortalecer tu presencia en línea.--}}
{{--                    </p>--}}
{{--                </div>--}}
{{--                <div class="col-lg-6 wow fadeInUp pdi" data-wow-delay="0.5s" style="margin-top: 0!important;visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">--}}
{{--                        <div class="border-start border-5 border-primary1 ps-4 mb-5">--}}
{{--                            <h3 class="mb-0">--}}
{{--                                Marketing--}}
{{--                            </h3>--}}
{{--                        </div>--}}
{{--                        <p class="mb-4">--}}
{{--                            Nuestro equipo entiende que el marketing digital va más allá de simplemente tener un sitio web. Es la habilidad de utilizar diversas herramientas y plataformas digitales--}}
{{--                            para atraer, interactuar y convertir a tus clientes potenciales en clientes satisfechos. Con estas estrategias personalizadas te ayudaremos a alcanzar tus metas comerciales.--}}
{{--                        </p>--}}
{{--                        <div class="border-start border-5 border-primary1 ps-4 mb-5">--}}
{{--                            <h3 class="mb-0">--}}
{{--                                Diseño digital--}}
{{--                            </h3>--}}
{{--                        </div>--}}
{{--                        <p class="mb-4">--}}
{{--                            Estamos comprometidos con la excelencia y la satisfacción del cliente. Trabajaremos de cerca contigo para entender tus necesidades y plasmar--}}
{{--                            tus ideas en un diseño digital que te haga brillar en el competitivo mundo en línea.--}}
{{--                        </p>--}}
{{--                </div>--}}
{{--                <div class="col-lg-6 wow fadeInUp pdi" data-wow-delay="0.5s" style="margin-top: 0!important;visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">--}}
{{--                        <div class="border-start border-5 border-primary1 ps-4 mb-5">--}}
{{--                            <h3 class="mb-0">--}}
{{--                                Modelado 3D--}}
{{--                            </h3>--}}
{{--                        </div>--}}
{{--                        <p class="mb-4">--}}
{{--                            Nuestro equipo entiende que el marketing digital va más allá de simplemente tener un sitio web. Es la habilidad de utilizar diversas herramientas y plataformas digitales--}}
{{--                            para atraer, interactuar y convertir a tus clientes potenciales en clientes satisfechos. Con estas estrategias personalizadas te ayudaremos a alcanzar tus metas comerciales.--}}
{{--                        </p>--}}
{{--                </div>--}}
{{--                <div class="col-lg-6 wow fadeInUp pdi" data-wow-delay="0.5s" style="margin-top: 0!important;visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">--}}
{{--                        <div class="border-start border-5 border-primary1 ps-4 mb-5">--}}
{{--                            <h3 class="mb-0">--}}
{{--                                Realidad aumentada y virtual--}}
{{--                            </h3>--}}
{{--                        </div>--}}
{{--                        <p class="mb-4">--}}
{{--                            Estamos comprometidos con la excelencia y la satisfacción del cliente. Trabajaremos de cerca contigo para entender tus necesidades y plasmar--}}
{{--                            tus ideas en un diseño digital que te haga brillar en el competitivo mundo en línea.--}}
{{--                        </p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
@endsection


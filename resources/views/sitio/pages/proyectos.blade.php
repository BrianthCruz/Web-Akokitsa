@extends('sitio.layout.principal')

@section('custom_css')
    <style>
        @media (max-width:600px) {
            .page-header {
                background: url(../assets/img/ODScel2.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
            }
        }
        @media (min-width:601px){
            .page-header{
                background: url(../assets/img/ODSpc2.png) center center no-repeat !important;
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
    <div class="container-xxl" style="padding-top: 2rem">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="position-relative overflow-hidden h-100" style="min-height: 300px; min-width: 100%">
                        <img src="{{asset('assets/img/odsp.jpg')}}" alt="" style="width: 100%;height: 100%">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin: auto 0 auto; padding-top:1rem;text-align:center;visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <h1 class="display-6 mb-0">
                            <span style="color:#FFC40A;">A</span>kokitsa con la ODS
                        </h1>
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="width: 100%!important; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <p style="margin-top: 1rem" class="mb-4">
                            Como parte de nuestra misión de contribuir al bienestar global, estamos emocionados de lanzar nuestra
                            iniciativa en línea para formar parte de los Objetivos de Desarrollo Sostenible (ODS) de las Naciones
                            Unidos
                        </p>
                        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="text-align: center;width: 100%!important; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                            <a class="btn btn-primary1" style="font-size: 25px" target="_blank" href="https://www.un.org/sustainabledevelopment/es/objetivos-de-desarrollo-sostenible/">Más sobre la ODS</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-xxl py-5" style="padding-bottom: 2rem!important;">
        <div class="container">
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h1 class="display-6 mb-0">
                            Objetivos
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <div class="service-text position-relative text-center h-100 p-4">
                        <h5 class="mb-3">Educación Cultural</h5>
                        <p>
                            · Proporciona información sobre la historia y significado detrás del Dia de Muertos, destacando sus raíces culturales y su importancia en la tradición mexicana.<br>· Ofrece datos sobre los elementos tradicionales de las ofrendas.

                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <div class="service-text position-relative text-center h-100 p-4">
                        <h5 class="mb-3">Exploración Interactiva</h5>
                        <p>
                            · Permitir a los usuarios explorar virtualmente altares típicos mediante realidad aumentada, proporcionando una experiencia inmersiva.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <div class="service-text position-relative text-center h-100 p-4">
                        <h5 class="mb-3">Motivación para participar</h5>
                        <p>
                            · Incentivar la participación activa en las celebraciones del Día de Muertos, ya sea creando ofrendas o compartiendo sus experiencias en redes sociales vinculadas.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <style>
        @media (max-width:600px) {
            .page-header2 {
                background:url(../assets/img/altarcel1.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
                margin-top: 3rem;
            }
        }
        @media (min-width:601px){
            .page-header2 {
                background: url(../assets/img/altarpc1.png) center center no-repeat !important;
                background-size: cover !important;
                height: 290px;
                margin-top: 3rem;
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

    <div class="container" style="padding-top: 4rem">
        <div class="row" style="text-align: center">
            <h1>Aprende sobre la tradición mexicana<br>
                <span style="color:#FFC40A;">dia de muertos</span><br>
                a través de una experiencia en<br>
                <span style="color: #EA4B94">realidad aumentada</span>
            </h1>
        </div>
        <div class="row" style="padding-bottom: 3rem; padding-top: 3rem">
            <p style="text-align: center;">AkokiltAR busca fomentar e impulsar la tradición del día de muertos en las generaciones más jóvenes, al darle visibilidad a esta tradición, contribuimos a la preservación de la cultura en México y a la educación de esta tradición en niños, jóvenes y extranjeros,
                permitiendo convertir a AkokiltAR en una referencia de esta tradición para México y el mundo.<br><br>
                AkokiltAR es una marca que utiliza elementos mexicanos en su diseño y que su principal impulso visual sea el uso de elementos de la cultura mexicana en cada uno de sus proyectos para mantener la identidad de México muy presente.</div>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/rendercatrina2.jpeg")}}" alt="">
                    <div class="service-text position-relative text-center p-4">
                        <h5>Render de catrina</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/render1.jpg")}}" alt="">
                    <div class="service-text position-relative text-center p-4">
                        <h5>Render de altar de muertos</h5>
                    </div>
                </div>
            </div>
        </div>
</div>
    <div class="container" style="padding-top: 2rem">
        <img class="imgP" src="{{asset("assets/img/diaMuertos.png")}}" alt="" style="width: 100%; height: 100%">
    </div>

{{--    <div class="container-xxl py-5">--}}
{{--        <div class="container">--}}
{{--            <div class="row g-5 align-items-end mb-5">--}}
{{--                <div class="wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">--}}
{{--                    <div class="border-start border-5 border-primary ps-4">--}}
{{--                        <h1 class="display-6 mb-0">--}}
{{--                            Dia de muertos--}}
{{--                        </h1>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="margin: auto 0px; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">--}}
{{--                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="text-align: center; width: 100% !important; visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">--}}
{{--                        <p style="margin-top: 1rem;" class="mb-4">--}}
{{--                            El Día de Muertos en la visión indígena implica el retorno transitorio de las ánimas de los difuntos, quienes regresan a casa, al mundo de los vivos, para convivir con los familiares--}}
{{--                            y para nutrirse de la esencia del alimento que se les ofrece en los altares puestos en su honor.<br><br>--}}
{{--                            En esta celebración de Día de Muertos, la muerte no representa una ausencia sino a una presencia viva; la--}}
{{--                            muerte es un símbolo de la vida que se materializa en el altar ofrecido. En este sentido se trata de una celebración que conlleva una gran trascendencia popular ya que comprende diversos significados, desde filosóficos hasta materiales.</p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="pdi col-lg-6 text-lg-end wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">--}}
{{--                    <img class="w-100 h-100" src="{{asset('assets/img/altar.jpeg')}}" alt="" style="min-width: 100%;min-height: ">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

        <style>
            @media (max-width:600px) {
                .page-header3 {
                    background:url(../assets/img/cempaBannerCel.png) center center no-repeat !important;
                    background-size: cover !important;
                    height: 320px;
                    margin-top: 3rem;
                }
            }
            @media (min-width:601px){
                .page-header3 {
                    background: url(../assets/img/cempaBanner.png) center center no-repeat !important;
                    background-size: cover !important;
                    height: 290px;
                    margin-top: 3rem;
                }
            }
        </style>

    <div class="container-fluid page-header3 py-5 mb-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible;
    animation-delay: 0.1s;animation-name: fadeIn;">
        <div class="container text-center py-5">
            <nav aria-label="breadcrumb animated slideInDown">
            </nav>
        </div>
    </div>

    <div class="container" style="padding-top: 4rem">
        <div class="row" style="text-align: center">
            <h1>Conoce el significado de cada<br>
                <span style="color:#FFC40A;">elemento del altar de muertos</span><br>
                explorando ciudad cempasúchil<br>
                 en <span style="color: #EA4B94">realidad virtual</span>
            </h1>
        </div>
        <div class="row" style="padding-bottom: 3rem; padding-top: 3rem">
            <p style="text-align: center;">El videojuego de realidad virtual "Ciudad Cempasúchil" tiene como objetivo
            lograr a través de acertijos y adivinanzas que el jugador vaya aprendiendo el significado de
            cada elemento en el altar de muertos, con el fin de enriquecer el conocimiento sobre esta
            tradición</p></div>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/escena.png")}}" alt="">
                    <div class="service-text position-relative text-center p-4">
                        <h5>Render de catrina</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/kiosko.png")}}" alt="">
                    <div class="service-text position-relative text-center p-4">
                        <h5>Render de altar de muertos</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/colina.jpg")}}" alt="">
                    <div class="service-text position-relative text-center p-4">
                        <h5>Render de altar de muertos</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5" style="padding-bottom: 1rem!important;">
        <div class="container">
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h1 class="display-6 mb-0">
                            Personajes
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row g-4 justify-content-center">
{{--            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">--}}
{{--                <div class="service-item bg-light overflow-hidden h-100">--}}
{{--                    <img class="img-fluid" src="{{asset("assets/img/marta.png")}}" alt="">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">--}}
{{--                <div class="service-item bg-light overflow-hidden h-100">--}}
{{--                    <img class="img-fluid" src="{{asset("assets/img/marta.png")}}" alt="">--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="col-lg-12 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-text overflow-hidden h-100" style="display: flex; justify-content: center; align-items:center; background-color: #FDA12B; border-radius: .5rem">
                    <div class="service-text position-relative p-4">
                        <h1>Todas nuestras<span style="color: #EA4B94"> catrinas</span><br>tienen personalidades únicas</h1>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/lourdes.png")}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/marta.png")}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/xochilt.png")}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/pamela.png")}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/chicharita.png")}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                <div class="service-item bg-light overflow-hidden h-100">
                    <img class="img-fluid" src="{{asset("assets/img/magaly.png")}}" alt="">
                </div>
            </div>

        </div>
    </div>

@endsection

@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        @media (max-width:600px) {
            .page-header {
                background: url(../assets/img/produtel.png) center center no-repeat !important;
                background-size: cover !important;
                height: 320px;
            }
        }
        @media (min-width:601px){
            .page-header {
                background: url(../assets/img/producom1.png) center center no-repeat !important;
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
            <div class="row g-5 align-items-end mb-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                    <div class="border-start border-5 border-primary ps-4">
                        <h6 class="text-body text-uppercase mb-2">Nuestros productos</h6>
                        <h1 class="display-6 mb-0">
                            Merchandising
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
            @foreach($producto as $item)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;"{{$item->id}}>
                        <div class="service-item bg-light overflow-hidden h-100" style="border-radius: 0rem 0rem 1rem 1rem !important;">
                            <img class="img-fluid" src="{{asset('imagenes/producto/'.$item->imagen)}}" alt="">
                            <div class="service-text position-relative text-center h-100 p-4">
                                <h5 class="mb-3">{{$item->nombre}}</h5>
                                <p>
                                    {{$item->descripcion}}
                                </p>
                                <h5 class="mb-3">${{$item->precioPublico}}</h5>
                                <a style="font-size: 19px" target="_blank" class="btn btn-primary1 small" href="https://wa.me/message/J5NZETF6LZQ2K1">Consigue aquí<i class="fa fa-arrow-right ms-3"></i></a>
                            </div>
                        </div>
                    </div>
            @endforeach
            </div>
        </div>
    </div>

@endsection

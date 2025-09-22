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
                <h1 class="m-0" style="color: #341C48">Detalles producto</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li style="color: #341C48" class="breadcrumb-item">Productos</li>
                    <li style="color: #341C48" class="breadcrumb-item">Detalle - {{$data->nombre}}</li>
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
                <div class="col-lg-12 col-sm-12 col-12">

                    <div class="card-body">
                        {!!Form::open(['route' => 'carrito.add', 'method' => 'post']) !!}
                        <input type="hidden" name="identpro" value="{{$data->id}}">
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <div class="col-12">
                                    <img src="{{URL::asset('imagenes/producto').'/'.$data->imagen}}" class="product-image" alt="Product Image">
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <h1 class="my-3">{{$data->nombre}}</h1>
                                <h2 class="mb-0">
                                    Precio ${{$data->precioPublico}}
                                </h2>
                                <p class="my-3">{{$data->descripcion}}</p>
                                <label>
                                    Cantidad disponible: {{$data->cantidadDisponible.' '.$data->presentacion}}
                                </label><br>
                                <label>
                                    Cantidad solicitada:
                                </label>
                                <input style="margin-left: 10px; width: 75px" type="number" name="cantidad_compra" id="cantidad_compra" value="1" min="1" max="{{$data->cantidadDisponible}}">

{{--                                <h4 class="mt-3">Size <small>Please select one</small></h4>--}}
{{--                                <div class="btn-group btn-group-toggle" data-toggle="buttons">--}}
{{--                                    <label class="btn btn-default text-center">--}}
{{--                                        <input type="radio" name="color_option" id="color_option_b1" autocomplete="off">--}}
{{--                                        <span class="text-xl">S</span>--}}
{{--                                        <br>--}}
{{--                                        Small--}}
{{--                                    </label>--}}
{{--                                    <label class="btn btn-default text-center">--}}
{{--                                        <input type="radio" name="color_option" id="color_option_b2" autocomplete="off">--}}
{{--                                        <span class="text-xl">M</span>--}}
{{--                                        <br>--}}
{{--                                        Medium--}}
{{--                                    </label>--}}
{{--                                    <label class="btn btn-default text-center">--}}
{{--                                        <input type="radio" name="color_option" id="color_option_b3" autocomplete="off">--}}
{{--                                        <span class="text-xl">L</span>--}}
{{--                                        <br>--}}
{{--                                        Large--}}
{{--                                    </label>--}}
{{--                                    <label class="btn btn-default text-center">--}}
{{--                                        <input type="radio" name="color_option" id="color_option_b4" autocomplete="off">--}}
{{--                                        <span class="text-xl">XL</span>--}}
{{--                                        <br>--}}
{{--                                        Xtra-Large--}}
{{--                                    </label>--}}
{{--                                </div>--}}

                                <div class="mt-4" style="display: flex; justify-content: center">
                                    <a style="margin: 1rem;background-color: #FFC40A;border-radius: .5rem; border-color:#FFC40A" type="button" href="{{route('producto.index')}}" class="btn btn-default btn-lg btn-flat" title="Regresar vista principal"><i class="fa fa-arrow-left fa-lg mr-2"></i>Volver</a>
                                    <button style="margin: 1rem;border-radius: .5rem" type="submit" class="btn btn-primary btn-lg btn-flat" title="Agregar al carrito"><i class="fas fa-cart-plus fa-lg mr-2"></i>Agregar al carrito</button>
{{--                                    <div class="btn btn-primary btn-lg btn-flat">--}}
{{--                                        <i class="fas fa-cart-plus fa-lg mr-2"></i>--}}
{{--                                        Agregar al carrito--}}
{{--                                    </div>--}}
{{--                                    <div class="btn btn-default btn-lg btn-flat">--}}
{{--                                        <a href="">--}}
{{--                                        <i class="fas fa-backward fa-lg mr-2"></i>--}}
{{--                                        Volver--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        const existencia = {!! json_encode($data) !!};
        jQuery(document).ready(function(){
            // Listen for the input event.
            jQuery("#cantidad_compra").on('input', function (evt) {
                // Allow only numbers.
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
                if(jQuery(this).val() > existencia['cantidadDisponible']){
                    $('#cantidad_compra').val(existencia['cantidadDisponible']);
                }
            });
        });
    </script>
@endsection

<div class="container-fluid bg-dark footer mt-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn;">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h1 class="text-white mb-4">
                    <img style="height:60px;" src="{{asset('assets/img/logo.png')}}"alt="..." />
                    <i class="text-primary me-0"></i>akokitsa
                </h1>
                <p>
                    Empresa enfocada en el diseño y desarrollo web <br> Te ayudamos a diseñar tu emprendimiento
                </p>
                <div class="d-flex pt-2">
                    <a class="btn btn-square btn-outline-primary me-1" target="_blank" href="https://wa.me/message/J5NZETF6LZQ2K1"><i class="fab fa-whatsapp"></i></a>
                    <a class="btn btn-square btn-outline-primary me-1" target="_blank" href="https://www.facebook.com/Akokitsa-117333888059434"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-outline-primary me-1" target="_blank" href="https://instagram.com/akokitsa?igshid=MzRlODBiNWFlZA=="><i class="fab fa-instagram"></i></a>
               </div>
            </div>
            <div style="padding-right:0 !important;" class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Contacto</h4>
                <p>
                    <i class="fa fa-map-marker-alt me-3"></i>UTCV
                </p>
                <p><i class="fa fa-phone-alt me-3"></i>+52 271-264-7332</p>
                <p style="display: flow"><i class="fa fa-envelope me-3"></i>contacto@akokitsa.utcv-tievnd.com</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Enlaces del sitio</h4>
                <a class="btn btn-link" href="https://akokitsa.utcv-tievnd.com/sitio/home">Inicio</a>
                <a class="btn btn-link" href="https://akokitsa.utcv-tievnd.com/sitio/conocenos">Conócenos</a>
                <a class="btn btn-link" href="https://akokitsa.utcv-tievnd.com/sitio/contactanos">Contáctanos</a>
                <a class="btn btn-link" href="https://akokitsa.utcv-tievnd.com/sitio/servicios">Nuestros servicios</a>
                <a class="btn btn-link" href="https://akokitsa.utcv-tievnd.com/sitio/productos">Nuestros productos</a>
                <a class="btn btn-link" href="https://akokitsa.utcv-tievnd.com/login">Iniciar sesión</a>
                <a class="btn btn-link" href="{{route('sitio.politicas')}}">Aviso de privacidad</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Novedades</h4>
                <p>Ingresa tu correo para recibir más información acerca de akokitsa</p>
                <div class="position-relative mx-auto" style="max-width: 100%">
                    <form action="{{ route('registrar.correo') }}" method="post">
                        @csrf
                    <input class="form-control bg-transparent w-100 py-3 pe-5" type="email" name="email" id="email" required placeholder="Correo electrónico">
                    @error('email')
                    <div style="color: #FFFFFF; margin-top: 1rem">{{ 'Ese correo ya esta regristrado' }}</div>
                    @enderror
                    @if (session('success'))
                        <div style="color: #FFFFFF; margin-top: 1rem">{{ session('success') }}</div>
                    @endif
                    <button type="submit" class="btn btn-primary1 py-2 top-0 end-0 mt-2 me-2">
                        Enviar
                    </button>
                </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    © <a style="color: white" href="#">akokitsa</a>, Todos los derechos reservados.
                </div>
            </div>
        </div>
    </div>
</div>


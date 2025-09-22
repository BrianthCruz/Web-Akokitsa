@extends('sitio.layout.principal')


@section('contenido')
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s" style="visibility: visible;
    animation-delay: 0.1s;animation-name: fadeIn;">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white  slideInDown mb-4">Registrate</h1>
            <nav aria-label="breadcrumb animated slideInDown">
            </nav>
        </div>
    </div>
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row">
                <div class="col-4 border-start border-5 border-primary ps-4 mb-5">
                    <h6 class="text-body text-uppercase mb-2">Crea una cuenta</h6>
                    <h1 class="display-6 mb-0">
                        If You Have Any Query, Please Contact Us
                    </h1>
                    <p class="col-8">
                        The contact form is currently inactive. Get a functional and
                        working contact form with Ajax &amp; PHP in a few minutes. Just copy
                        and paste the files, add a little code and you're done.
                        <a href="https://htmlcodex.com/contact-form">Download Now</a>.
                    </p>
                </div>
                <div class="col-8" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <form>
                        <div class="row g-3" >
                            <div class="col-md-6" style="padding-bottom: 1rem">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" id="name" placeholder="Your Name">
                                    <label for="name">Nombre(s)</label>
                                </div>
                            </div>
                            <div class="col-md-6"style="padding-bottom: 1rem">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" id="apellidop" placeholder="Tu apellido parterno">
                                    <label for="apellidop">Apellido paterno</label>
                                </div>
                            </div>
                            <div class="col-md-6"style="padding-bottom: 1rem">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" id="apellidom" placeholder="Tu apellido materno">
                                    <label for="apellidom">Apellido materno</label>
                                </div>
                            </div>
                            <div class="col-md-6"style="padding-bottom: 1rem">
                                <div class="form-floating">
                                    <input type="email" class="form-control border-0 bg-light" id="email" placeholder="Your Email">
                                    <label for="email">Correo electronico</label>
                                </div>
                            </div>
                            <div class="col-md-6"style="padding-bottom: 1rem">
                                <div class="form-floating">
                                    <input type="password" class="form-control border-0 bg-light" id="contrasena" placeholder="Tu contraseña">
                                    <label for="contrasena">Contraseña</label>
                                </div>
                            </div>
                            <div class="col-md-6"style="padding-bottom: 1rem">
                                <div class="form-floating">
                                    <input type="password" class="form-control border-0 bg-light" id="contrasenac" placeholder="Ingresa de nueva tu contraseña">
                                    <label for="contrasenac">Confirmar contraseña</label>
                                </div>
                            </div>
                            <button class="btn btn-primary py-3 px-5" type="submit">
                                Registrarse
                            </button>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>


    <h1>Aqui te registras</h1>
@endsection


<nav style="background-color: #FFC40A" class="navbar navbar-expand-lg navbar-light sticky-top px-4 px-lg-5 py-lg-0">
            <a href="https://akokitsa.utcv-tievnd.com/sitio/home" class="navbar-brand align-items-center">
                <h1 style="color:#341C48;" class="m-0">
                    <img style="height:70px;" src="{{asset('assets/img/logo.png')}}"alt="..." />
                    akokitsa
                </h1>
            </a>
            <button
                type="button"
                class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-3 py-lg-0">
                    <a style="font-size: 15px;padding-left:0; margin-left:0;" href="{{route('sitio.home')}}" class="nav-item nav-link">Inicio</a>
                    <a style="font-size: 15px;" href="{{route('sitio.conocenos')}}" class="nav-item nav-link">Conócenos</a>
                    <a style="font-size: 15px;" href="{{route('sitio.servicios')}}" class="nav-item nav-link">Servicios</a>
                    <a style="font-size: 15px;" href="{{route('sitio.productos')}}" class="nav-item nav-link">Productos</a>
                    <a style="font-size: 15px;" href="{{route('sitio.contactanos')}}" class="nav-item nav-link">Contáctanos</a>
                    <a style="font-size: 15px;" href="{{route('sitio.proyectos')}}" class="nav-item nav-link">Proyectos</a>
                    <a style="font-size: 15px;" href="{{route('login')}}" class="nav-item nav-link">Iniciar sesión</a>
                </div>
            </div>
        </nav>




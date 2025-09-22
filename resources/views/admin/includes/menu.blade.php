<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a style="background-color:#FFC40A; color: #341C48" href="https://akokitsa.utcv-tievnd.com/sitio/home" class="brand-link">
        <img src="{{asset('admin/dist/img/logo.png')}}" alt="Akokitsa" class="brand-image elevation-3">
        <span class="brand-text">Akokitsa</span>
    </a>

    <!-- Sidebar -->
    <div style="background-color: #341C48;" class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div style="border-bottom: 2px solid #fff; padding-bottom: 0!important;" class="mt-3 pb-3 mb-3 d-flex">
                <div class="image" style="padding-left: 1.4rem">
                    <i class="nav-icon fa fa-user"></i>
                </div>
            <div class="info1" style="padding: 0px 5px 5px 10px;">
                <p>Hola</p>
            </div>
            <div class="col-lg-8" style="padding-left: 0">
                {{ Auth::user()->name }}
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav style="background-color: #341C48;" class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                @canany(['Administrador','Trabajador'])
                        <li class="nav-header">Menú Administrador</li>
                @endcanany
                @can('Administrador')
                <li class="nav-item">
                    <a href="{{route('home')}}" class="nav-link">
                        <i class="nav-icon fa fa-home"></i>
                        <p>
                            Inicio
                        </p>
                    </a>
                </li>
                @endcan
                @can('Administrador')
                <li class="nav-item">
                    <a href="{{route('user.index')}}" class="nav-link">
                        <i class="nav-icon fa fa-address-book"></i>
                        <p>
                            Usuarios
                        </p>
                    </a>
                </li>
                @endcan
                @can('Administrador')
                <li class="nav-item">
                    <a href="{{route('cliente.index')}}" class="nav-link">
                        <i class="nav-icon fa fa-users"></i>
                        <p>
                            Clientes
                        </p>
                    </a>
                </li>
                @endcan

                @canany(['Administrador','Trabajador'])
                    <li class="nav-item">
                        <a href="{{route('mns.index')}}" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Mensajes
                            </p>
                        </a>
                    </li>
                @endcanany
                @can(['Administrador'])
                <li class="nav-item">
                    <a href="{{route('carrito.ventas')}}" class="nav-link">
                        <i class="nav-icon fa fa-cart-arrow-down"></i>
                        <p>
                            Ventas
                        </p>
                    </a>
                </li>
                @endcan
                @canany(['Administrador','Trabajador'])
                    <li class="nav-item">
                        <a href="{{route('producto.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-shopping-bag"></i>
                            <p>
                                Productos
                            </p>
                        </a>
                    </li>
                @endcanany
                @can('Administrador')
                <li class="nav-item">
                    <a href="{{route('categoria.index')}}" class="nav-link">
                        <i class="nav-icon fa fa-server"></i>
                        <p>
                            Categorías
                        </p>
                    </a>
                </li>
                @endcan
                @can('Administrador')
                <li class="nav-item">
                    <a href="{{route('marca.index')}}" class="nav-link">
                        <i class="nav-icon fa fa-certificate"></i>
                        <p>
                            Marca
                        </p>
                    </a>
                </li>
                @endcan

                @can('Cliente')
                    <li class="nav-header">Menú Cliente</li>
                @endcan
                @can('Cliente')
                    <li class="nav-item">
                        <a href="{{route('cliente.perfil')}}" class="nav-link">
                            <i class="nav-icon fa fa-user-circle"></i>
                            <p>
                                Perfil
                            </p>
                        </a>
                    </li>
                @endcan
                @can('Cliente')
                    <li class="nav-item">
                        <a href="{{route('producto.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-shopping-bag"></i>
                            <p>
                                Productos
                            </p>
                        </a>
                    </li>
                @endcan
                @can('Cliente')
                <li class="nav-item">
                    <a href="{{route('carrito.showdata')}}" class="nav-link">
                        <i class="nav-icon fa fa-shopping-cart"></i>
                        <p>
                            Carrito
                        </p>
                    </a>
                </li>
                @endcan
                @can('Cliente')
                <li class="nav-item">
                    <a href="{{route('carrito.historial')}}" class="nav-link">
                        <i class="nav-icon fa fa-history"></i>
                        <p>
                            Historial de compra
                        </p>
                    </a>
                </li>
                @endcan

                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link"
                       onclick="event.preventDefault();
                       document.getElementById('logout-form').submit();" class="dropdown-item">
                        <!-- Message Start -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            {{ csrf_field() }}
                        </form>
                        <i class="nav-icon fas fa-door-open"></i>
                        <p>Cerrar sesión</p>
                        <!-- Message End -->
                    </a>
                </li>
            </ul>
      </nav>

        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

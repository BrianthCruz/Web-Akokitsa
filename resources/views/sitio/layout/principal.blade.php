<!DOCTYPE html>
<html lang="es">
<head>
    @include('sitio.includes.head')
    @yield('style.css')
</head>

<body>


    @include('sitio.includes.menu')

    @yield('contenido')

<!-- Footer Start -->

@include('sitio.includes.footer')
<!-- Footer End -->
@include('sitio.includes.script')
</body>
</html>


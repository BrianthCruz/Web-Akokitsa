<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.includes.head')
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div style="background-color: #FFC40A!important;" class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__wobble" src="{{asset('admin/dist/img/logo.png')}}" alt="Akokitsa" height="250" width="250">
    </div>

<style>
    @media (min-width: 992px) {
        .ocu{
            transform: translate(-130%);
        }
    }
</style>
    <nav style="background-color:#FFC40A " class="main-header navbar navbar-expand navbar-dark">
        <!-- Left navbar links -->
        <ul class="ocu navbar-nav">
            <li class="nav-item">
                <a style="background-color: #341C48;" class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->
    @include('admin.includes.menu')
    <!-- Content Wrapper. Contains page content -->
    <div style="background-color: #FFFFFF" class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div style="background-color: #FFFFFF" class="content-header">
            @yield('encabezado')
        </div>
        <!-- /.content-header -->
        <!-- Main content -->
        <section class="content">
            @yield('contenido')
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <footer style="background-color: #341C48; color: #FFFFFF" class="main-footer">
        @include('admin.includes.footer')
    </footer>
</div>
<!-- ./wrapper -->
@include('admin.includes.script')

</body>
</html>

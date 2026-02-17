<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fastkart admin is super flexible, powerful, clean & modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, dashboard template, responsive admin template">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{ asset('assetsAdmin/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assetsAdmin/images/favicon.png') }}" type="image/x-icon">
    <title>Admin | @yield('title', 'Dashboard')</title>
    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Linear Icon css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/linearicon.css') }}">
    <!-- Fontawesome css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/font-awesome.css') }}">
    <!-- Themify icon css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/themify.css') }}">
    <!-- Ratio css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/ratio.css') }}">
    <!-- Remixicon css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/remixicon.css') }}">
    <!-- Feather icon css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/feather-icon.css') }}">
    <!-- Plugins css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/animate.css') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/bootstrap.css') }}">
    <!-- Vector map css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vector-map.css') }}">
    <!-- Slick slider css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/vendors/slick.css') }}">
    <!-- App css -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>

<body>
    <!-- tap on top start -->
    <div class="tap-top">
        <span class="lnr lnr-chevron-up"></span>
    </div>
    <!-- tap on tap end -->

    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">

        <!-- Page Header Start-->
        <div class="page-header">
            <div class="header-wrapper m-0">

                <div class="header-logo-wrapper p-0">
                    <div class="logo-wrapper">
                        <a href="{{ route('admin.dashboard') }}">
                            <img class="img-fluid main-logo" src="{{ asset('assetsAdmin/images/logo/1.png') }}" alt="logo">
                            <img class="img-fluid white-logo" src="{{ asset('assetsAdmin/images/logo/1-white.png') }}" alt="logo">
                        </a>
                    </div>

                    <div class="toggle-sidebar">
                        <i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i>
                        <a href="{{ route('admin.dashboard') }}">
                            <img src="{{ asset('assetsAdmin/images/logo/1.png') }}" class="img-fluid" alt="">
                        </a>
                    </div>
                </div>

                <!-- RIGHT MENU -->
                <div class="nav-right col-6 pull-right right-header p-0">
                    <ul class="nav-menus">

                        <li>
                            <span class="header-search">
                                <i class="ri-search-line"></i>
                            </span>
                        </li>

                        <li>
                            <div class="mode">
                                <i class="ri-moon-line"></i>
                            </div>
                        </li>

                        <!-- USER MENU -->
                        <li class="profile-nav onhover-dropdown pe-0 me-0">
                            <div class="media profile-media">
                                <img class="user-profile rounded-circle"
                                    src="{{ asset('assetsAdmin/images/users/4.jpg') }}" alt="">
                                <div class="user-name-hide media-body">
                                    <span>{{ Auth::user()->name }}</span>
                                    <p class="mb-0 font-roboto">
                                        Admin <i class="middle ri-arrow-down-s-line"></i>
                                    </p>
                                </div>
                            </div>

                            <ul class="profile-dropdown onhover-show-div">
                                <li>
                                    <a href="{{ route('dashboard') }}">
                                        <i data-feather="home"></i>
                                        <span>Ir al sitio</span>
                                    </a>
                                </li>

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i data-feather="log-out"></i>
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
        <!-- Page Header Ends-->

        <!-- Page Body Start-->
        <div class="page-body-wrapper">

            <!-- Page Sidebar Start-->
            <div class="sidebar-wrapper">
                <div id="sidebarEffect"></div>

                <div class="logo-wrapper logo-wrapper-center">
                    <a href="{{ route('admin.dashboard') }}">
                        <img class="img-fluid for-white"
                            src="{{ asset('assetsAdmin/images/logo/full-white.png') }}" alt="logo">
                    </a>

                    <div class="back-btn">
                        <i class="fa fa-angle-left"></i>
                    </div>

                    <div class="toggle-sidebar">
                        <i class="ri-apps-line status_toggle middle sidebar-toggle"></i>
                    </div>
                </div>

                <div class="logo-icon-wrapper">
                    <a href="{{ route('admin.dashboard') }}">
                        <img class="img-fluid main-logo main-white"
                            src="{{ asset('assetsAdmin/images/logo/logo.png') }}" alt="logo">
                        <img class="img-fluid main-logo main-dark"
                            src="{{ asset('assetsAdmin/images/logo/logo-white.png') }}" alt="logo">
                    </a>
                </div>

                <nav class="sidebar-main">
                    <div class="left-arrow" id="left-arrow">
                        <i data-feather="arrow-left"></i>
                    </div>

                    <div id="sidebar-menu">
                        <ul class="sidebar-links" id="simple-bar">

                            {{-- Dashboard --}}
                            <li class="sidebar-list">
                                <a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.dashboard') }}">
                                    <i class="ri-home-line"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            {{-- Productos --}}
                            <li class="sidebar-list">
                                <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                                    <i class="ri-store-3-line"></i>
                                    <span>Productos</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    <li>
                                        <a href="{{ route('admin.products.index') }}">Listado</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.products.create') }}">Crear</a>
                                    </li>
                                </ul>
                            </li>

                            {{-- Categorías --}}
                            <li class="sidebar-list">
                                <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                                    <i class="ri-list-check-2"></i>
                                    <span>Categorías</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    <li>
                                        <a href="{{ route('admin.categories.index') }}">Listado</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.categories.create') }}">Crear</a>
                                    </li>
                                </ul>
                            </li>

                            {{-- Marcas --}}
                            <li class="sidebar-list">
                                <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                                    <i class="ri-price-tag-3-line"></i>
                                    <span>Marcas</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    <li>
                                        <a href="{{ route('admin.brands.index') }}">Listado</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.brands.create') }}">Crear</a>
                                    </li>
                                </ul>
                            </li>

                            {{-- Usuarios --}}
                            <li class="sidebar-list">
                                <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                                    <i class="ri-user-line"></i>
                                    <span>Usuarios</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    <li>
                                        <a href="{{ route('admin.users.index') }}">Listado</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.users.create') }}">Crear</a>
                                    </li>
                                </ul>
                            </li>

                            {{-- Órdenes --}}
                            <li class="sidebar-list">
                                <a class="sidebar-link sidebar-title link-nav"
                                href="{{ route('admin.orders.index') }}">
                                    <i class="ri-shopping-cart-line"></i>
                                    <span>Órdenes</span>
                                </a>
                            </li>

                        </ul>
                    </div>

                    <div class="right-arrow" id="right-arrow">
                        <i data-feather="arrow-right"></i>
                    </div>
                </nav>
            </div>
            <!-- Page Sidebar Ends-->

            <!-- index body start -->
            <div class="page-body">
                <div class="container-fluid">
                    @yield('content')
                </div>

                <div class="container-fluid">
                    <footer class="footer">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <p class="mb-0">© {{ date('Y') }} Admin Panel</p>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>
            <!-- index body end -->

        </div>
        <!-- Page Body End-->
    </div>
    <!-- page-wrapper End-->

    <!-- latest js -->
    <script src="{{ asset('assetsAdmin/js/jquery-3.6.0.min.js') }}"></script>
    <!-- Bootstrap js -->
    <script src="{{ asset('assetsAdmin/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- feather icon js -->
    <script src="{{ asset('assetsAdmin/js/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/icons/feather-icon/feather-icon.js') }}"></script>
    <!-- scrollbar simplebar js -->
    <script src="{{ asset('assetsAdmin/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/scrollbar/custom.js') }}"></script>
    <!-- Sidebar jquery -->
    <script src="{{ asset('assetsAdmin/js/config.js') }}"></script>
    <!-- tooltip init js -->
    <script src="{{ asset('assetsAdmin/js/tooltip-init.js') }}"></script>
    <!-- Plugins JS -->
    <script src="{{ asset('assetsAdmin/js/sidebar-menu.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/notify/index.js') }}"></script>
    <!-- Apexchart js -->
    <script src="{{ asset('assetsAdmin/js/chart/apex-chart/apex-chart1.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/chart/apex-chart/moment.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/chart/apex-chart/apex-chart.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/chart/apex-chart/stock-prices.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/chart/apex-chart/chart-custom1.js') }}"></script>
    <!-- slick slider js -->
    <script src="{{ asset('assetsAdmin/js/slick.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/custom-slick.js') }}"></script>
    <!-- customizer js -->
    <script src="{{ asset('assetsAdmin/js/customizer.js') }}"></script>
    <!-- ratio js -->
    <script src="{{ asset('assetsAdmin/js/ratio.js') }}"></script>
    <!-- sidebar effect -->
    <script src="{{ asset('assetsAdmin/js/sidebareffect.js') }}"></script>
    <!-- Theme js -->
    <script src="{{ asset('assetsAdmin/js/script.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    @stack('scripts')
</body>
</html>

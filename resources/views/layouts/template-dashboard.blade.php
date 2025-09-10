<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="image/ico" href="/img/yuhlezlogo.png">
    <meta name="keywords"
        content="software house tegal, software provider, spasi, creative space, spasi creative space, spasi tegal, sinema pantura, bikin aplikasi tegal, bikin aplikasi, aplikasi tegal, industri kreatif, digital content, software custom, erp, kasir, website tegal, website brbebes, software tegal, tegal, jasa pembuatan website, website murah, custom website, website, web app, yuhlez, solusi bisnis anda">
    <meta name="description" content="The Best Solution For Custom Websites & Web App, Software House Tegal" />
    <meta name="author" content="YUHLEZ" />
    <title>GRIFF - @yield('title')</title>
    @include('layouts.script_js_css')
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center mt-3 mb-3" href="{{ route('dashboard') }}">
                <div class="sidebar-brand-icon">
                    <img class="img-fluid w-lg" src="/img/logo.png" alt="griff-logo" loading="lazy">
                </div>
            </a>
            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Home</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider">
            <!-- Heading -->
            @if (Auth::user()->role == 'user')
            <div class="sidebar-heading">
                Activity
            </div>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('ticket') }}">
                    <i class="fas fa-fw fa-ticket-alt"></i>
                    <span>Ticket</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('vote') }}">
                    <i class="fas fa-fw fa-vote-yea"></i>
                    <span>Vote</span></a>
            </li>
            @endif
            @if (Auth::user()->role == 'checker')
            <div class="sidebar-heading">
                Task
            </div>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('checkin') }}">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                    <span>Check In</span></a>
            </li>
            @endif
            @if (Auth::user()->role == 'admin')
            <!-- Heading -->
            <div class="sidebar-heading">
                Manage
            </div>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('session') }}">
                    <i class="fas fa-fw fa-clock"></i>
                    <span>Session</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('film') }}">
                    <i class="fas fa-fw fa-video"></i>
                    <span>Film</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('user') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>User Checker</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('vote_session') }}">
                    <i class="fas fa-fw fa-vote-yea"></i>
                    <span>Vote Session</span></a>
            </li>
            @endif
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle" onclick="navbar()"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" onclick="navbar()" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 text-gray-600 medium"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>{{ Auth::user()->name }}</span>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800 text-uppercase">@yield('title')</h1>
                    @yield('content')
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>
                            Copyright &copy;
                            <script>
                                document.write(new Date().getFullYear())
                            </script>
                            <a href="https://www.yuhlez.com/" target="_blank">YUHLEZ Software House</a>. All rights
                            reserved.
                        </span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Are you sure you want to logout?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="{{ route('logout') }}">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        if (/Mobi|Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            navbar();
        }

        function navbar() {
            let box = document.getElementById("page-top");
            let nav = document.getElementById("accordionSidebar");

            if (box.classList.contains("sidebar-toggled")) {
                box.classList.remove("sidebar-toggled");
            } else {
                box.classList.add("sidebar-toggled");
            }

            if (nav.classList.contains("toggled")) {
                nav.classList.remove("toggled");
            } else {
                nav.classList.add("toggled");
            }
        }
    </script>
</body>

</html>
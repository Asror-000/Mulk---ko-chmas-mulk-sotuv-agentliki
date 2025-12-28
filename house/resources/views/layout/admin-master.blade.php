<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="author" content="" />
        <title>Mulk-admin panel</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{asset('admin/css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="{{route('admin.dashboard')}}">Mulk - Admin panel</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0"  action="{{ route('admin.search') }}" method="GET">
                <div class="input-group">
                    <input class="form-control" type="text"  name="q" value="{{ request('q') }}" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!">{{ Auth::user()->email }}</a></li>
                        <li><hr class="dropdown-divider" /></li>

                        <form action="{{route('logout')}}" method="POST">
                            @csrf
                            <button class="dropdown-item" type="submit">Chiqish</button>
                        </form>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="{{route('admin.dashboard')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                        @if(auth()->user() && auth()->user()->role === 'admin')

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Mijozlar
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{route('admin.properties.index')}}">Mijozlar</a>
                                    <a class="nav-link" href="{{route('admin.agents.index')}}">Agentlar</a>
                                </nav>
                            </div>
                        @endif    
                            <div class="sb-sidenav-menu-heading">Addons</div>
@if(auth()->user() && auth()->user()->role === 'admin')
    <a class="nav-link" href="{{ route('admin.districts.index') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
        Rayonlar
    </a>
    <a class="nav-link" href="{{ route('admin.properties.pending') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
        Pendinglar
    </a>
    <a class="nav-link" href="{{ route('admin.users.index') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
        Foydalanuvchilar
    </a>
    <a class="nav-link" href="{{ route('admin.teams.index') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
        Biznig jamoa
    </a>
    <a class="nav-link" href="{{ route('admin.reviews.index') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
        Otzivlar
    </a>
    <a class="nav-link" href="{{ route('admin.ourcontacts.index') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
        Bizning manzilmiz
    </a>
    <a class="nav-link" href="{{ route('admin.hrefs.index') }}">
        <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
        Ishtimoiy tarmoqlar
    </a>
@endif


                        @if(auth()->user() && auth()->user()->role === 'agent')

                            <a class="nav-link" href="{{route('agent.properties.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Men uchun mijozlar
                            </a>

                        @endif    
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>























  <div id="layoutSidenav_content">
            
            @yield('content')

                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>










        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{asset('admin/js/scripts.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('admin/assets/demo/chart-area-demo.js') }}"></script>
        <script src="{{ asset('admin/assets/demo/chart-bar-demo.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js') }}" crossorigin="anonymous"></script>
        <script src="{{asset('admin/js/datatables-simple-demo.js') }}"></script>
    </body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Dashboard - Invitation</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Custom CSS -->
    <link href="{{ asset('/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/custom.css') }}" rel="stylesheet">

    <style>
        /* Sidebar untuk mobile: full overlay */
        @media (max-width: 767.98px) {
            #sidebarMenu {
                position: fixed;
                top: 0;
                left: 0;
                width: 250px;
                height: 100vh;
                background-color: #fff;
                z-index: 1040;
                overflow-y: auto;
                transform: translateX(-260px);
                transition: transform 0.3s ease-in-out;
                box-shadow: 2px 0 12px rgba(0, 0, 0, 0.15);
            }

            #sidebarMenu.show {
                transform: translateX(0);
            }

            body.sidebar-open {
                overflow: hidden;
            }

            main {
                padding-left: 0 !important;
            }
        }

        /* Sidebar menu item hover & active */
        #sidebarMenu .nav-link {
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            margin: 0.25rem 0;
            color: #495057;
            font-weight: 500;
            transition: all 0.2s;
        }

        #sidebarMenu .nav-link:hover {
            background-color: #e7f1ff;
            color: #0d6efd;
        }

        #sidebarMenu .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
        }

        #sidebarMenu .nav-link i {
            font-size: 1.1rem;
        }
    </style>
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container-fluid">

            <!-- Burger Toggler (Mobile) -->
            <button id="sidebarToggle" class="btn btn-primary d-md-none me-2">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                50th Anniversary
            </a>

            <div class="d-flex align-items-center ms-auto">
                <span class="text-white me-3">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar shadow-sm">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">

                        <li class="nav-item mb-1">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link {{ request()->routeIs('admin.undangan.*') ? 'active' : '' }}"
                                href="{{ route('admin.undangan.index') }}">
                                <i class="bi bi-building me-2"></i> Undangan
                            </a>
                        </li>

                        <li class="nav-item mb-1">
                            <a class="nav-link {{ request()->routeIs('admin.scan_now.*') ? 'active' : '' }}"
                                href="{{ route('admin.scan_now') }}">
                                <i class="bi bi-qr-code-scan me-2"></i> Scan QR
                            </a>
                        </li>

                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Bootstrap 5 JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Custom Sidebar Toggle JS -->
    <script>
        $(document).ready(function() {
            const sidebar = $('#sidebarMenu');
            const toggleBtn = $('#sidebarToggle');

            toggleBtn.on('click', function() {
                sidebar.toggleClass('show');
                $('body').toggleClass('sidebar-open');
            });

            // Klik di luar sidebar untuk menutup (mobile)
            $(document).on('click touchstart', function(e) {
                if ($(window).width() < 768) {
                    if (!$(e.target).closest('#sidebarMenu, #sidebarToggle').length && sidebar.hasClass(
                            'show')) {
                        sidebar.removeClass('show');
                        $('body').removeClass('sidebar-open');
                    }
                }
            });
        });
    </script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                pageLength: 10,
                order: [
                    [0, 'asc']
                ], // urut berdasarkan kolom No
                columnDefs: [{
                        orderable: false,
                        targets: 3
                    } // disable sorting di kolom Aksi
                ]
            });
        });
    </script>



</body>

</html>

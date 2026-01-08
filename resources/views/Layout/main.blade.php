<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets_Dashboard/img/kaiadmin/logo_light.svg') }}" type="image/x-icon" />


    <!-- Fonts and icons -->
    {{-- <script src="{{ asset('assets_Dashboard/js/plugin/webfont/webfont.min.js') }}"></script> --}}

    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{{ asset('assets_Dashboard/css/fonts.min.css') }}"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">


    <style>
        button.no-background {
            background: none;
            border: none;
            color: inherit;
            font: inherit;
            padding: 0;
            margin: 0;
            cursor: pointer;
            outline: none;
        }
    </style>
    @stack('script')
    @stack('style')


    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets_Dashboard/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets_Dashboard/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets_Dashboard/css/kaiadmin.min.css') }}" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset('assets_Dashboard/css/demo.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Teko:wght@400;500;600&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700&display=swap" />
    <link rel="stylesheet" href="{{ asset('assets_Login/css/index.css') }}" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">


    <style>
        /* Sidebar Styles */

        body {
            background-color: #f4f4f4;

        }

        .sidebar {
            background-color: #222424;
            color: #fff;
        }

        .sidebar .nav-item a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease, background-color 0.3s ease;
        }

        .sidebar .nav-item a:hover {
            color: #b5872c;
        }

        .sidebar .nav-item.active a {
            color: #b5872c;
        }

        .sidebar .nav-item a i {
            margin-right: 10px;
        }

        /* Sidebar Collapse Styles */
        .sidebar .collapse .sub-item {
            padding-left: 20px;
            transition: color 0.3s ease;
        }

        .sidebar .collapse .sub-item:hover {
            color: #b5872c;
        }

        /* Sidebar Header */
        .logo-header {
            background-color: #DBDBDB;
            padding: 15px;
        }

        /* Main Panel */
        .main-panel {
            background-color: #f4f4f4;
            color: #222424;
        }

        .main-header {
            background-color: #222424;
            color: #fff;
        }

        .main-header .navbar .nav-link {
            color: #fff;
            transition: color 0.3s ease;
        }

        .main-header .navbar .nav-link:hover {
            color: #b5872c;
        }

        /* Footer Styles */
        .footer {
            background-color: #222424;
            color: #fff;
        }

        .footer .nav-link {
            color: #fff;
            transition: color 0.3s ease;
        }

        .footer .nav-link:hover {
            color: #b5872c;
        }

        /* Buttons */
        .btn-outline-dark {
            color: #222424;
            border-color: #b5872c;
            transition: all 0.3s ease;
        }

        .btn-outline-dark:hover {
            color: #fff;
            background-color: #b5872c;
            border-color: #b5872c;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            background-color: #222424;
            color: #fff;
        }

        .dropdown-menu .dropdown-item {
            color: #fff;
            transition: color 0.3s ease, background-color 0.3s ease;
        }

        .dropdown-menu .dropdown-item:hover {
            color: #b5872c;
            background-color: #333333;
        }

        .sidebar.collapsed {
            width: 75px;
            /* عرض مخفض للشريط */

        }

        .sidebar-wrapper {
            overflow-y: auto;
            /* يضمن ظهور كل المحتوى القابل للتمرير */
        }
    </style>




</head>

<body>

    @php
        $newMessageCount = \App\Models\Message::where('is_new', true)->count();
    @endphp
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" style="background-color: #222424">

            <div class="sidebar-logo">
                <div class="logo-header">
                    <a href="{{ route('home') }}" class="logo"
                        style="display: flex; align-items: center; text-decoration: none;">
                        <img src="{{ asset('assets_Dashboard/img/kaiadmin/logo_light.svg') }}" alt="navbar brand"
                            class="navbar-brand" style="height: 40px; margin-right: 10px;" />
                        <span style="color: #222424; font-size: 20px; font-weight: bold;">REFLECTART</span>
                    </a>

                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar"  style="weight: 40px; height: 40px;">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler" style="weight: 40px; height: 40px;">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                </div>
            </div>
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        {{-- <li class="nav-item ">
                            <a href="{{ route('home') }}" class="collapsed" aria-expanded="false" style="color:#fff">
                                Home
                            </a>
                        </li> --}}


                        <div class="line-1"></div>
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>

                            <h4 class="text-section" style="color: #fff">Home</h4>

                        </li>
                        <div class="line-1"></div>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#base">
                                <p style="color:#fff">About reflectart</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="base">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="{{ route('public_information.index') }}">
                                            <span class="sub-item" style="color:#fff">Public Information</span>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#tables">
                                <p style="color:#fff">Tables</p>
                                <span class="caret">

                                </span>
                            </a>
                            <div class="collapse" id="tables">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="{{ route('services.index') }}">
                                            <span class="sub-item" style="color:#fff">Services</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('categories.index') }}">
                                            <span class="sub-item" style="color:#fff">Categories</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('projects.index') }}">
                                            <span class="sub-item" style="color:#fff">Projects</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('briefs.index') }}">
                                            <span class="sub-item" style="color:#fff">Briefs</span>

                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('messages.index') }}">
                                            <span class="sub-item" style="color:#fff">Messages</span>

                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('clients.index') }}">
                                            <span class="sub-item" style="color:#fff">Clients</span>

                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li>


                        </li>
                    </ul>
                </div>
            </div>
        </div>


        <!-- End Sidebar -->
        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header">
                        <a href="{{ route('home') }}" class="logo">
                            <img src="{{ asset('assets_Dashboard/img/kaiadmin/logo_light.svg') }}" alt="navbar brand"
                                class="navbar-brand" height="20" />
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>
                            <button class="btn btn-toggle sidenav-toggler">
                                <i class="gg-menu-left"></i>
                            </button>
                        </div>
                        <button class="topbar-toggler more">
                            <i class="gg-more-vertical-alt"></i>
                        </button>
                    </div>
                    <!-- End Logo Header -->
                </div>
                <!-- Navbar Header -->
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">


                    <div class="container-fluid">


                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">


                            <li class="nav-item topbar-icon dropdown hidden-caret position-relative">
                                <a class="nav-link dropdown-toggle" href="#" id="messageDropdown"
                                    role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="fa fa-envelope"></i>

                                    @if ($newMessageCount > 0)
                                        <span class="rounded-circle position-absolute"
                                            style="
                                                display: inline-block;
                                                width: 8px;
                                                height: 8px;
                                                background-color: rgb(219, 34, 34);
                                                border: 2px solid red;
                                                box-shadow: 0 0 4px rgba(255, 0, 0, 0.6);
                                                top: 0;
                                                left: 0;
                                                transform: translate(50%, -50%);
                                            ">
                                        </span>
                                    @endif
                                </a>
                                <ul class="dropdown-menu messages-notif-box animated fadeIn"
                                    aria-labelledby="messageDropdown">
                                    <li>
                                        <div class="dropdown-title d-flex justify-content-between align-items-center"
                                            style="color: #b5872c">
                                            Messages
                                        </div>
                                    </li>
                                    <li>
                                        <a class="see-all" href="{{ route('messages.index') }}"
                                            style="color: #fff">See
                                            all
                                            messages<i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                                    aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="{{ asset('assets_Login/img/old_logo.png') }}" alt="..."
                                            class="avatar-img rounded-circle" />
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7" style="color: #fff">Hi,</span>
                                        <span class="fw-bold" style="color: #fff">reflectart</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">
                                                    <img src="{{ asset('assets_Login/img/old_logo.png') }}"
                                                        alt="image profile" class="avatar-img rounded" />
                                                </div>
                                                <div class="u-text">
                                                    <h4 style="color: #b5872c">reflectart</h4>
                                                    <p class="text" style="color: #fff">reflecrtart@info.net</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div
                                                style="display: flex; justify-content: center; gap: 20px; margin-bottom: 20px;">
                                                <a class="nav-link" href="#"
                                                    style="color: #fff; font-size: 20px;">
                                                    <i class="fab fa-facebook-f"></i> <!-- أيقونة فيسبوك -->
                                                </a>
                                                <a class="nav-link" href="mailto:info@refelectart.net"
                                                    style="color: #fff; font-size: 20px;">
                                                    <i class="fa fa-envelope"></i> 
                                                </a>
                                                <a class="nav-link" href="#" target="_blank"
                                                    style="color: #fff; font-size: 20px;">
                                                    <i class="fa fa-home"></i> 
                                                </a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                            <div class="text-center">
                                                <form action="{{ url('logout') }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-dark"
                                                        style="color: #fff">Logout</button>
                                                </form>
                                            </div>
                                            <div class="dropdown-divider"></div>
                                        </li>
                                    </div>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- End Navbar -->




            </div>


            <div class="container">
                <div class="page-inner">
                    @if ($errors->any())
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: "Erorr!",
                                    html: `{!! implode('<br>', $errors->all()) !!}`,
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#d33"
                                });
                            });
                        </script>
                    @endif

                    @if (session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: "Success!",
                                    html: `<p>{{ session('success') }}</p>`,
                                    icon: "success",
                                    confirmButtonText: "Done",
                                    confirmButtonColor: "#3085d6"
                                });
                            });
                        </script>
                    @endif

                    @if (session('error'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: "Error!",
                                    html: `<p>{{ session('error') }}</p>`,
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#d33"
                                });
                            });
                        </script>
                    @endif

                    @yield('body')
                </div>
            </div>



        </div>

    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('assets_Dashboard/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets_Dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets_Dashboard/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('assets_Dashboard/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset('assets_Dashboard/js/plugin/chart.js/chart.min.js') }}"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset('assets_Dashboard/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    <script src="{{ asset('assets_Dashboard/js/plugin/chart-circle/circles.min.js') }}"></script>

    <!-- Datatables -->
    <script src="{{ asset('assets_Dashboard/js/plugin/datatables/datatables.min.js') }}"></script>

    {{-- <!-- Bootstrap Notify -->
    <script src="{{ asset('assets_Dashboard/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script> --}}

    <!-- jQuery Vector Maps -->
    <script src="{{ asset('assets_Dashboard/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets_Dashboard/js/plugin/jsvectormap/world.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('assets_Dashboard/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset('assets_Dashboard/js/kaiadmin.min.js') }}"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="{{ asset('assets_Dashboard/js/setting-demo.js') }}"></script>
    <script src="{{ asset('assets_Dashboard/js/demo.js') }}"></script>





    <script>
        $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#177dff",
            fillColor: "rgba(23, 125, 255, 0.14)",
        });

        $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#f3545d",
            fillColor: "rgba(243, 84, 93, .14)",
        });

        $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#ffa534",
            fillColor: "rgba(255, 165, 52, .14)",
        });
    </script>
</body>

</html>

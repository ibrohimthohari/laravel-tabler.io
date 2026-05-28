<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', getSetting('app_name', 'Enterprise')) - {{ getSetting('app_name', 'Enterprise') }}</title>
    @if(getSetting('app_icon'))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . getSetting('app_icon')) }}">
    @endif

    <script>
        (function() {
            var theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <!-- CSS / JS using Vite -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])

    <style>
        /* Desktop-only styles for sidebar layouts */
        @media (min-width: 1200px) {
            .layout-sidebar .page-wrapper {
                margin-inline-start: var(--tblr-sidebar-width, 15rem);
            }
            .layout-sidebar.sidebar-right .page-wrapper {
                margin-inline-start: 0;
                margin-inline-end: var(--tblr-sidebar-width, 15rem);
            }
            .layout-sidebar #navbar-menu-collapse {
                display: none !important;
            }
            
            .layout-sidebar-narrow {
                --sidebar-item-pl: 0px !important;
            }
            .layout-sidebar-narrow .page-wrapper {
                margin-inline-start: 5rem !important;
            }
            .layout-sidebar-narrow .navbar-vertical {
                width: 5rem !important;
                overflow-x: hidden;
                align-items: center;
            }
            .layout-sidebar-narrow .brand-text,
            .layout-sidebar-narrow .nav-link-title {
                display: none !important;
            }
            .layout-sidebar-narrow .navbar-vertical .navbar-nav {
                width: 100%;
            }
            .layout-sidebar-narrow .navbar-vertical .nav-item {
                width: 100%;
            }
            .layout-sidebar-narrow .navbar-vertical .nav-link {
                justify-content: center !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                width: 100% !important;
                margin: 0 auto !important;
                text-align: center !important;
            }
            .layout-sidebar-narrow .navbar-vertical .nav-link-icon {
                margin-right: 0 !important;
                display: inline-flex !important;
                justify-content: center !important;
                align-items: center !important;
                width: auto !important;
            }
            .layout-sidebar-narrow .navbar-vertical .nav-link-icon i {
                font-size: 1.5rem;
            }
            .layout-sidebar-narrow .navbar-vertical .nav-link::after {
                display: none !important;
            }
            body:not(.layout-sidebar-narrow) .sidebar-tooltip-popup {
                display: none !important;
            }
            
            body:not(.layout-sidebar-narrow):not(.sidebar-right) #sidebar-toggle i::before {
                content: "\ea60" !important;
            }
            body.layout-sidebar-narrow:not(.sidebar-right) #sidebar-toggle i::before {
                content: "\ea61" !important;
            }
            body.sidebar-right:not(.layout-sidebar-narrow) #sidebar-toggle i::before {
                content: "\ea61" !important;
            }
            body.sidebar-right.layout-sidebar-narrow #sidebar-toggle i::before {
                content: "\ea60" !important;
            }

            body.sidebar-right #sidebar-vertical {
                left: auto !important;
                right: 0 !important;
                border-right-width: 0 !important;
                border-left: 1px solid var(--tblr-border-color, #e6e7e9) !important;
            }
        }

        /* Mobile/Tablet styles: convert sidebar mode to top-navbar mode */
        @media (max-width: 1199.98px) {
            #sidebar-vertical {
                display: none !important;
            }
            .page-wrapper {
                margin-inline-start: 0 !important;
                margin-inline-end: 0 !important;
            }
        }

        /* Show/Hide navbar menu configurations based on active layout mode */
        .layout-navbar .layout-navbar-menu {
            display: flex;
        }
        .layout-navbar .layout-sidebar-menu {
            display: none !important;
        }

        .layout-sidebar .layout-navbar-menu {
            display: none !important;
        }
        .layout-sidebar .layout-sidebar-menu {
            display: none !important;
        }

        @media (max-width: 1199.98px) {
            .layout-sidebar .layout-sidebar-menu {
                display: flex !important;
            }
        }

        .layout-navbar .navbar-vertical {
            display: none !important;
        }
        .layout-navbar .page-wrapper {
            margin-inline-start: 0 !important;
            margin-inline-end: 0 !important;
        }

        /* Custom sidebar dropdown arrow transitions: closed -> right (>), open -> down (v) */
        .navbar-vertical .dropdown-toggle::after {
            transform: rotate(-135deg) !important;
            transition: transform 0.2s ease !important;
        }
        .navbar-vertical .dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(-45deg) !important;
        }

        body.layout-fluid .container-xl {
            max-width: 100% !important;
        }

        [data-bs-theme="dark"] .theme-icon-light {
            display: none !important;
        }
        [data-bs-theme="light"] .theme-icon-dark {
            display: none !important;
        }
        html:not([data-bs-theme="dark"]) .theme-icon-dark {
            display: none;
        }
        html[data-bs-theme="dark"] .theme-icon-light {
            display: none;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="page">
        <script>
            (function() {
                var layout = localStorage.getItem('layout_mode') || 'sidebar';
                var pos = localStorage.getItem('sidebar_position') || 'left';
                var width = localStorage.getItem('content_width') || 'boxed';
                
                if (width === 'fluid') {
                    document.body.classList.add('layout-fluid');
                }
                
                if (layout === 'navbar') {
                    document.body.classList.add('layout-navbar');
                } else {
                    document.body.classList.add('layout-sidebar');
                    if (pos === 'right') {
                        document.body.classList.add('sidebar-right');
                    }
                    if (localStorage.getItem('sidebar_narrow') === 'true') {
                        document.body.classList.add('layout-sidebar-narrow');
                    }
                }
            })();
        </script>
        
        <!-- Sidebar -->
        @include('layouts.partials.sidebar')

        <div class="page-wrapper">
            <!-- Navbar -->
            @include('layouts.partials.navbar')

            <!-- Page Header -->
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            @yield('breadcrumb')
                            <h2 class="page-title">
                                @yield('title', 'Dashboard')
                            </h2>
                        </div>
                        <!-- Page title actions -->
                        <div class="col-auto ms-auto d-print-none">
                            @yield('page-actions')
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Body -->
            <div class="page-body">
                <div class="container-xl">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <div class="d-flex">
                                <div class="me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                                </div>
                                <div>
                                    {{ session('success') }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex">
                                <div class="me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 8v4" /><path d="M12 16h.01" /></svg>
                                </div>
                                <div>
                                    {{ session('error') }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; {{ date('Y') }}
                                    <a href="#" class="link-secondary">{{ getSetting('app_name', 'Enterprise') }}</a>.
                                    All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    
    <!-- Settings offcanvas -->
    @include('layouts.partials.settings')

    <!-- Scripts / Modals stack -->
    @stack('modals')
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebar-toggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function () {
                    const isNarrow = document.body.classList.toggle('layout-sidebar-narrow');
                    localStorage.setItem('sidebar_narrow', isNarrow);
                });
            }
        });
    </script>
</body>
</html>

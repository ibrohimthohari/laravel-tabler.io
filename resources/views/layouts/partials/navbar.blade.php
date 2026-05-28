<header class="navbar navbar-expand-xl d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu-collapse"
            aria-controls="navbar-menu-collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-xl-2">
            <a href="{{ url('/') }}">
                @if(getSetting('app_logo'))
                    <img src="{{ asset('storage/' . getSetting('app_logo')) }}" alt="{{ getSetting('app_name', 'Enterprise') }}" style="width: {{ getSetting('app_logo_width', '120') }}px; height: {{ getSetting('app_logo_height', '30') }}px; object-fit: contain;">
                @else
                    <span class="fs-2 fw-bold">{{ getSetting('app_name', 'Enterprise') }}</span>
                @endif
            </a>
        </h1>
        <div class="navbar-nav flex-row order-md-last align-items-center gap-2">
            <div class="nav-item d-none d-md-flex">
                <a href="#" class="nav-link px-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-settings"
                    aria-label="Settings">
                    <i class="ti ti-settings fs-2"></i>
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link px-0" id="dark-mode-toggle" data-bs-toggle="tooltip"
                    title="Toggle dark mode">
                    <i class="ti ti-sun theme-icon-light fs-2"></i>
                    <i class="ti ti-moon theme-icon-dark fs-2"></i>
                </a>
            </div>
            @auth
                <div class="nav-item dropdown d-none d-md-flex me-3">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                        aria-label="Open notifications">
                        <i class="ti ti-bell fs-2"></i>
                        <span class="badge bg-red ms-1 badge-sm"></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-card">
                        <div class="card">
                            <div class="card-body">
                                <p class="text-muted mb-0">{{ __('Tidak ada notifikasi') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                        aria-label="Open user menu">
                        <span class="avatar avatar-sm"
                            style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }})"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div class="small">{{ auth()->user()->name }}</div>
                            <div class="text-secondary small">{{ auth()->user()->role->name ?? 'User' }}</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="ti ti-user me-2"></i> {{ __('Profile') }}
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="ti ti-logout me-2"></i> {{ __('Logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu-collapse">
            <!-- Navbar Menu List (for layout-navbar mode) -->
            <ul class="navbar-nav layout-navbar-menu">
                @php $navbarMenus = function_exists('getNavbarMenu') ? getNavbarMenu() : []; @endphp
                @foreach ($navbarMenus as $menu)
                    @php
                        $children = $menu->child;
                        $hasChild = $children && $children->count() > 0;
                        $isActive = isMenuActive($menu);
                    @endphp
                    @if ($hasChild)
                        <li class="nav-item dropdown {{ $isActive ? 'active' : '' }}"
                            id="nav-menu-{{ $menu->id ?? $loop->index }}">
                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside" role="button"
                                aria-expanded="{{ $isActive ? 'true' : 'false' }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-{{ $menu->icon ?? 'circle' }}"></i>
                                </span>
                                <span class="nav-link-title">{{ menuLabel($menu) }}</span>
                            </a>

                            <div class="dropdown-menu">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        @foreach ($menu->child as $submenu1)
                                            @php
                                                $subChildren = $submenu1->child;
                                                $hasSubChild = $subChildren && $subChildren->count() > 0;
                                                $isSubActive = isMenuActive($submenu1);
                                            @endphp
                                            @if ($hasSubChild)
                                                <div class="dropend">
                                                    <a class="dropdown-item dropdown-toggle {{ $isSubActive ? 'active' : '' }}"
                                                        href="javascript:void(0)" data-bs-toggle="dropdown"
                                                        data-bs-auto-close="outside" role="button"
                                                        aria-expanded="{{ $isSubActive ? 'true' : 'false' }}">
                                                        {{ menuLabel($submenu1) }}
                                                    </a>
                                                    <div class="dropdown-menu">
                                                        @foreach ($submenu1->child as $submenu2)
                                                            @php $isSub2Active = isMenuActive($submenu2); @endphp
                                                            <a href="{{ menuUrl($submenu2) }}"
                                                                class="dropdown-item {{ $isSub2Active ? 'active' : '' }}">
                                                                {{ menuLabel($submenu2) }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <a href="{{ menuUrl($submenu1) }}"
                                                    class="dropdown-item {{ $isSubActive ? 'active' : '' }}">
                                                    {{ menuLabel($submenu1) }}
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </li>
                    @else
                        <li class="nav-item {{ $isActive ? 'active' : '' }}">
                            <a class="nav-link" href="{{ menuUrl($menu) }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-{{ $menu->icon ?? 'circle' }}"></i>
                                </span>
                                <span class="nav-link-title">{{ menuLabel($menu) }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>

            <!-- Sidebar Menu List (displayed inside navbar on mobile/tablet when layout is 'sidebar') -->
            <ul class="navbar-nav layout-sidebar-menu">
                @php $sidebarMenus = function_exists('getSidebarMenu') ? getSidebarMenu() : []; @endphp
                @foreach ($sidebarMenus as $menu)
                    <x-menu.sidebar-item :item="$menu" />
                @endforeach
            </ul>
        </div>
    </div>
</header>

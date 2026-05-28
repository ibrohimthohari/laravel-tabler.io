<aside class="navbar navbar-vertical navbar-expand-xl" id="sidebar-vertical" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark px-3">
            <a href="{{ url('/') }}">
                @if(getSetting('app_logo'))
                    <img src="{{ asset('storage/' . getSetting('app_logo')) }}" alt="{{ getSetting('app_name', 'Enterprise') }}" class="brand-text" style="width: {{ getSetting('app_logo_width', '120') }}px; height: {{ getSetting('app_logo_height', '30') }}px; object-fit: contain;">
                @else
                    <span class="fs-2 fw-bold brand-text">{{ getSetting('app_name', 'Enterprise') }}</span>
                @endif
            </a>
        </h1>
        <div class="collapse navbar-collapse flex-grow-1" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                @php $sidebarMenus = getSidebarMenu(); @endphp
                @if (count($sidebarMenus) > 0)
                    @foreach ($sidebarMenus as $item)
                        <x-menu.sidebar-item :item="$item" />
                    @endforeach
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)">
                            <span class="nav-link-title text-muted">{{ __('Tidak ada menu') }}</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        <div class="mt-auto d-none d-xl-flex p-3 w-100 justify-content-center border-top">
            <button class="btn btn-icon btn-sm btn-ghost-secondary w-100" id="sidebar-toggle" title="Toggle sidebar">
                <i class="ti ti-chevron-left fs-2"></i>
            </button>
        </div>
    </div>
</aside>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas-settings" aria-labelledby="offcanvas-settings-title">
    <div class="offcanvas-header">
        <h3 class="offcanvas-title" id="offcanvas-settings-title">{{ __('Pengaturan') }}</h3>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="card card-borderless mb-3">
            <div class="card-header">
                <h4 class="card-title">{{ __('Tampilan') }}</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">{{ __('Mode Gelap') }}</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="dark-mode-switch">
                        <label class="form-check-label" for="dark-mode-switch">{{ __('Aktifkan mode gelap') }}</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-borderless">
            <div class="card-header">
                <h4 class="card-title">{{ __('Layout') }}</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">{{ __('Mode Tampilan') }}</label>
                    <select class="form-select no-select2" id="layout-mode">
                        <option value="sidebar">{{ __('Sidebar') }}</option>
                        <option value="navbar">{{ __('Navbar Horizontal') }}</option>
                    </select>
                </div>
                <div class="mb-3" id="sidebar-position-group">
                    <label class="form-label">{{ __('Posisi Sidebar') }}</label>
                    <select class="form-select no-select2" id="sidebar-position">
                        <option value="left">{{ __('Kiri') }}</option>
                        <option value="right">{{ __('Kanan') }}</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('Lebar Konten') }}</label>
                    <select class="form-select no-select2" id="content-width">
                        <option value="boxed">{{ __('Kotak (Lebih Rapi)') }}</option>
                        <option value="fluid">{{ __('Penuh (Layar Lebar)') }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var darkModeSwitch = document.getElementById('dark-mode-switch');
        var darkModeToggle = document.getElementById('dark-mode-toggle');
        var layoutMode = document.getElementById('layout-mode');
        var sidebarPosition = document.getElementById('sidebar-position');
        var sidebarPositionGroup = document.getElementById('sidebar-position-group');
        var contentWidth = document.getElementById('content-width');

        function setTheme(isDark) {
            document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            if (darkModeSwitch) darkModeSwitch.checked = isDark;
        }

        function setLayout(mode) {
            var body = document.body;
            body.classList.remove('layout-sidebar', 'layout-navbar', 'sidebar-right');
            if (mode === 'navbar') {
                body.classList.add('layout-navbar');
            } else {
                body.classList.add('layout-sidebar');
                var pos = sidebarPosition ? sidebarPosition.value : 'left';
                if (pos === 'right') {
                    body.classList.add('sidebar-right');
                }
            }
            localStorage.setItem('layout_mode', mode);
            if (sidebarPositionGroup) {
                sidebarPositionGroup.style.display = mode === 'navbar' ? 'none' : '';
            }
        }

        function setSidebarPosition(pos) {
            var body = document.body;
            body.classList.remove('sidebar-right');
            if (pos === 'right') {
                body.classList.add('sidebar-right');
                var sidebar = document.getElementById('sidebar-vertical');
                if (sidebar) sidebar.classList.add('navbar-end');
            } else {
                var sidebar = document.getElementById('sidebar-vertical');
                if (sidebar) sidebar.classList.remove('navbar-end');
            }
            localStorage.setItem('sidebar_position', pos);
        }

        function setContentWidth(width) {
            var body = document.body;
            body.classList.remove('layout-fluid');
            if (width === 'fluid') {
                body.classList.add('layout-fluid');
            }
            localStorage.setItem('content_width', width);
        }

        var savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
            setTheme(savedTheme === 'dark');
        }

        var savedLayout = localStorage.getItem('layout_mode') || 'sidebar';
        if (layoutMode) {
            layoutMode.value = savedLayout;
            setLayout(savedLayout);
        }

        var savedPos = localStorage.getItem('sidebar_position') || 'left';
        if (sidebarPosition) {
            sidebarPosition.value = savedPos;
            setSidebarPosition(savedPos);
        }

        var savedWidth = localStorage.getItem('content_width') || 'boxed';
        if (contentWidth) {
            contentWidth.value = savedWidth;
            setContentWidth(savedWidth);
        }

        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', function(e) {
                e.preventDefault();
                var isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                setTheme(!isDark);
            });
        }

        if (darkModeSwitch) {
            darkModeSwitch.addEventListener('change', function() {
                setTheme(this.checked);
            });
        }

        if (layoutMode) {
            layoutMode.addEventListener('change', function() {
                setLayout(this.value);
            });
        }

        if (sidebarPosition) {
            sidebarPosition.addEventListener('change', function() {
                setSidebarPosition(this.value);
            });
        }

        if (contentWidth) {
            contentWidth.addEventListener('change', function() {
                setContentWidth(this.value);
            });
        }
    });
</script>
@endpush

<form id="updateform" method="POST" action="{{ route('master.menu.update', encrypt($menu->id)) }}">
    @csrf
    @method('PUT')
    <div class="card card-borderless mb-0">
        <div class="card-body row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label required">{{ __('Nama Menu') }}</label>
                <input type="text" name="name" id="name" value="{{ $menu->name }}" class="form-control" placeholder="{{ __('Nama Menu') }}" required>
                <div class="err_notif" id="err_name"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="code" class="form-label required">{{ __('Kode Menu') }}</label>
                <input type="text" name="code" id="code" value="{{ $menu->code }}" class="form-control" placeholder="{{ __('Misal: MNU_USER') }}" required>
                <div class="err_notif" id="err_code"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="route" class="form-label">{{ __('Route') }}</label>
                <input type="text" name="route" id="route" value="{{ $menu->route }}" class="form-control" placeholder="master.users.index">
                <div class="err_notif" id="err_route"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="url" class="form-label">{{ __('URL') }}</label>
                <input type="text" name="url" id="url" value="{{ $menu->url }}" class="form-control" placeholder="/external/page">
                <div class="err_notif" id="err_url"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="icon" class="form-label">{{ __('Icon (Tabler)') }} <a href="https://tabler.io/icons" target="_blank" tabindex="-1"><small>Lihat Referensi</small></a></label>
                <div class="input-group">
                    <span class="input-group-text"><i id="icon-preview" class="ti fs-3 {{ $menu->icon ? 'ti-' . $menu->icon : 'ti-circle' }}"></i></span>
                    <input type="text" name="icon" id="icon" value="{{ $menu->icon }}" class="form-control" placeholder="database, users, dsb">
                </div>
                <div class="err_notif" id="err_icon"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="parent_id" class="form-label">{{ __('Parent Menu') }}</label>
                <select name="parent_id" id="parent_id" class="form-select">
                    <option value="">{{ __('Tidak ada (Menu Utama)') }}</option>
                    @foreach ($parentMenus ?? [] as $parent)
                    <option value="{{ $parent->id }}" {{ $menu->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                </select>
                <div class="err_notif" id="err_parent_id"></div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="placement" class="form-label required">{{ __('Penempatan') }}</label>
                <select name="placement" id="placement" class="form-select" required>
                    <option value="sidebar" {{ $menu->placement == 'sidebar' ? 'selected' : '' }}>{{ __('Sidebar') }}</option>
                    <option value="navbar" {{ $menu->placement == 'navbar' ? 'selected' : '' }}>{{ __('Navbar') }}</option>
                    <option value="both" {{ $menu->placement == 'both' ? 'selected' : '' }}>{{ __('Keduanya') }}</option>
                </select>
                <div class="err_notif" id="err_placement"></div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="sort" class="form-label required">{{ __('Urutan') }}</label>
                <input type="number" name="sort" id="sort" value="{{ $menu->sort ?? 0 }}" class="form-control" required>
                <div class="err_notif" id="err_sort"></div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="permission_key" class="form-label">{{ __('Permission Key') }}</label>
                <input type="text" name="permission_key" id="permission_key" value="{{ $menu->permission_key }}" class="form-control" placeholder="read_user">
                <div class="err_notif" id="err_permission_key"></div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="active" id="active" value="1" {{ $menu->active ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">{{ __('Aktif (Status Data)') }}</label>
                </div>
                <div class="err_notif" id="err_active"></div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="visible" id="visible" value="1" {{ $menu->visible ? 'checked' : '' }}>
                    <label class="form-check-label" for="visible">{{ __('Terlihat (Tampil di Menu)') }}</label>
                </div>
                <div class="err_notif" id="err_visible"></div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">{{ __('Batal') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
        </div>
    </div>
</form>

<script>
    $('#icon').on('input', function() {
        var val = $(this).val();
        $('#icon-preview').attr('class', 'ti fs-3 ' + (val ? 'ti-' + val : 'ti-circle'));
    });
</script>

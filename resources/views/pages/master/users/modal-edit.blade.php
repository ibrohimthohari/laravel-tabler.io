<form id="updateform" method="POST" action="{{ route('master.users.update', $user->id) }}">
    @csrf
    @method('PUT')
    <div class="card card-borderless mb-0">
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label required">{{ __('Nama') }}</label>
                <input type="text" name="name" id="name" value="{{ $user->name }}" class="form-control"
                    placeholder="{{ __('Nama Lengkap') }}" required>
                <div class="err_notif" id="err_name"></div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label required">{{ __('Email') }}</label>
                <input type="email" name="email" id="email" value="{{ $user->email }}" class="form-control"
                    placeholder="your@email.com" required>
                <div class="err_notif" id="err_email"></div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="{{ __('Kosongkan jika tidak ingin mengubah') }}">
                <div class="err_notif" id="err_password"></div>
            </div>
            <div class="mb-3">
                <label for="role_id" class="form-label required">{{ __('Role') }}</label>
                <select name="role_id" id="role_id" class="form-select" required>
                    <option value="">{{ __('Pilih Role') }}</option>
                    @foreach ($roles ?? [] as $role)
                        <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
                <div class="err_notif" id="err_role_id"></div>
            </div>
            <div class="mb-3">
                <label for="organization_id" class="form-label">{{ __('Organisasi') }}</label>
                <select name="organization_id" id="organization_id" class="form-select">
                    <option value="">{{ __('Pilih Organisasi') }}</option>
                    @foreach ($organizations ?? [] as $organization)
                        <option value="{{ $organization->id }}"
                            {{ ($user->organization_id ?? '') == $organization->id ? 'selected' : '' }}>
                            {{ $organization->name }}</option>
                    @endforeach
                </select>
                <div class="err_notif" id="err_organization_id"></div>
            </div>
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                        {{ $user->is_active ?? true ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">{{ __('Aktif') }}</label>
                </div>
                <div class="err_notif" id="err_is_active"></div>
            </div>
            <div class="mb-3">
                <label class="form-label"><b>{{ __('Akses Menu') }}</b></label>
                <div class="card">
                    <div class="card-body" style="max-height: 250px; overflow-y: auto;">
                        <div class="row">
                            @foreach ($menus ?? [] as $r)
                                <div class="col-12 mb-2">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" id="menu_{{ $r->id }}"
                                            name="usermenu[]" value="{{ $r->id }}"
                                            @checked(in_array($r->id, $userMenus ?? []))>
                                        <span class="form-check-label">
                                            @if ($r->parent_id)
                                                @if ($r->parent->parent_id)
                                                    {{ $r->parent->parent->name . ' - ' }}
                                                @endif
                                                {{ $r->parent->name . ' - ' }}
                                            @endif
                                            {{ $r->name }}
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">{{ __('Batal') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
        </div>
    </div>
</form>

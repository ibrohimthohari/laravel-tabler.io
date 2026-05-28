<form id="updateform" method="POST" action="{{ route('master.roles.update', $role->id) }}">
    @csrf
    @method('PUT')
    <div class="card card-borderless mb-0">
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label required">{{ __('Nama Role') }}</label>
                <input type="text" name="name" id="name" value="{{ $role->name }}" class="form-control" placeholder="{{ __('Nama Role') }}" required>
                <div class="err_notif" id="err_name"></div>
            </div>
            <div class="mb-3">
                <label for="level_id" class="form-label required">{{ __('Level') }}</label>
                <select name="level_id" id="level_id" class="form-select" required>
                    <option value="">{{ __('Pilih Level') }}</option>
                    @foreach ($levels ?? [] as $level)
                    <option value="{{ $level->id }}" {{ ($role->level_id ?? '') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                    @endforeach
                </select>
                <div class="err_notif" id="err_level_id"></div>
            </div>
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ ($role->active ?? true) ? 'checked' : '' }}>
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
                                            name="rolemenu[]" value="{{ $r->id }}"
                                            {{ in_array($r->id, $roler ?? []) ? 'checked' : '' }}>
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


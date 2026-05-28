<form id="updateform" method="POST" action="{{ route('master.levels.update', $level->id) }}">
    @csrf
    @method('PUT')
    <div class="card card-borderless mb-0">
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label required">{{ __('Nama Level') }}</label>
                <input type="text" name="name" id="name" value="{{ $level->name }}" class="form-control" placeholder="{{ __('Nama Level') }}" required>
                <div class="err_notif" id="err_name"></div>
            </div>
            <div class="mb-3">
                <label for="code" class="form-label">{{ __('Kode') }}</label>
                <input type="text" name="code" id="code" value="{{ $level->code }}" class="form-control" placeholder="{{ __('Kode Level') }}">
                <div class="err_notif" id="err_code"></div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">{{ __('Deskripsi') }}</label>
                <textarea name="description" id="description" class="form-control" rows="3" placeholder="{{ __('Deskripsi Level') }}">{{ $level->description }}</textarea>
                <div class="err_notif" id="err_description"></div>
            </div>
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ ($level->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">{{ __('Aktif') }}</label>
                </div>
                <div class="err_notif" id="err_is_active"></div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">{{ __('Batal') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
        </div>
    </div>
</form>


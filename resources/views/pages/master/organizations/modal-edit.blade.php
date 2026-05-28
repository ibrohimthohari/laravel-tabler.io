<form id="updateform" method="POST" action="{{ route('master.organization.update', $organization->id) }}">
    @csrf
    @method('PUT')
    <div class="card card-borderless mb-0">
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label required">{{ __('Nama Organisasi') }}</label>
                <input type="text" name="name" id="name" value="{{ $organization->name }}" class="form-control" placeholder="{{ __('Nama Organisasi') }}" required>
                <div class="err_notif" id="err_name"></div>
            </div>
            <div class="mb-3">
                <label for="code" class="form-label">{{ __('Kode') }}</label>
                <input type="text" name="code" id="code" value="{{ $organization->code }}" class="form-control" placeholder="{{ __('Kode Organisasi') }}">
                <div class="err_notif" id="err_code"></div>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">{{ __('Alamat') }}</label>
                <textarea name="address" id="address" class="form-control" rows="3" placeholder="{{ __('Alamat') }}">{{ $organization->address }}</textarea>
                <div class="err_notif" id="err_address"></div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">{{ __('Telepon') }}</label>
                <input type="text" name="phone" id="phone" value="{{ $organization->phone }}" class="form-control" placeholder="{{ __('Nomor Telepon') }}">
                <div class="err_notif" id="err_phone"></div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="email" name="email" id="email" value="{{ $organization->email }}" class="form-control" placeholder="email@domain.com">
                <div class="err_notif" id="err_email"></div>
            </div>
            <div class="mb-3">
                <label for="website" class="form-label">{{ __('Website') }}</label>
                <input type="url" name="website" id="website" value="{{ $organization->website }}" class="form-control" placeholder="https://example.com">
                <div class="err_notif" id="err_website"></div>
            </div>
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ ($organization->active ?? true) ? 'checked' : '' }}>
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



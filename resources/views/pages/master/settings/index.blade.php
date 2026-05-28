@extends('layouts.app')

@section('title', __('Settings'))

@section('breadcrumb')
    <ol class="breadcrumb" aria-label="breadcrumbs">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="#">Settings</a></li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <form method="POST" action="{{ route('master.settings.update') }}" id="settings-form"
                enctype="multipart/form-data">
                @csrf
                <div class="card card-md">
                    <div class="row g-0">
                        <!-- Tabs Navigation -->
                        <div class="col-12 col-md-3 border-end">
                            <div class="card-body">
                                <h4 class="subheader mb-3">{{ __('Settings Group') }}</h4>
                                <div class="list-group list-group-transparent" role="tablist">
                                    @foreach ($settings as $group => $items)
                                        <a href="#tab-{{ $group }}"
                                            class="list-group-item list-group-item-action d-flex align-items-center {{ $loop->first ? 'active' : '' }}"
                                            data-bs-toggle="list" role="tab">
                                            <span class="me-2">
                                                @if ($group === 'general')
                                                    <i class="ti ti-adjustments-horizontal fs-2"></i>
                                                @elseif($group === 'mail')
                                                    <i class="ti ti-mail fs-2"></i>
                                                @elseif($group === 'system')
                                                    <i class="ti ti-cpu fs-2"></i>
                                                @else
                                                    <i class="ti ti-settings fs-2"></i>
                                                @endif
                                            </span>
                                            {{ __($group === 'general' ? 'General Settings' : ($group === 'mail' ? 'Mail Configuration' : ($group === 'system' ? 'System Settings' : ucfirst($group)))) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Tabs Content -->
                        <div class="col-12 col-md-9 d-flex flex-column">
                            <div class="card-body p-4">
                                <div class="tab-content">
                                    @foreach ($settings as $group => $items)
                                        <div class="tab-pane {{ $loop->first ? 'active show' : '' }}"
                                            id="tab-{{ $group }}" role="tabpanel">
                                            <h3 class="card-title mb-4">
                                                {{ __($group === 'general' ? 'General Settings' : ($group === 'mail' ? 'Mail Configuration' : ($group === 'system' ? 'System Settings' : ucfirst($group)))) }}
                                            </h3>
                                            <div class="row row-cards">
                                                @foreach ($items as $item)
                                                    <div class="col-12">
                                                        <div class="mb-3 row">
                                                            <label for="{{ $item->key }}"
                                                                class="col-md-3 col-form-label fw-semibold">
                                                                {{ __($item->description ?? ucfirst(str_replace('_', ' ', $item->key))) }}
                                                            </label>
                                                            <div class="col-md-9">
                                                                @if ($item->key === 'app_description')
                                                                    <textarea name="{{ $item->key }}" id="{{ $item->key }}" class="form-control" rows="4"
                                                                        placeholder="{{ __('Masukkan deskripsi...') }}">{{ $item->value }}</textarea>
                                                                @elseif($item->key === 'app_logo')
                                                                    <div class="d-flex align-items-center gap-3">
                                                                        @if ($item->value)
                                                                            <div class="border rounded p-2 bg-light d-flex align-items-center justify-content-center position-relative"
                                                                                style="width: 150px; height: 60px; overflow: hidden;"
                                                                                id="logo-preview-wrapper">
                                                                                <img src="{{ asset('storage/' . $item->value) }}"
                                                                                    alt="Logo"
                                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-1"
                                                                                    style="padding: 2px;"
                                                                                    onclick="deleteLogoPreview()"
                                                                                    title="{{ __('Hapus Logo') }}">
                                                                                    <i class="ti ti-x fs-4"></i>
                                                                                </button>
                                                                            </div>
                                                                        @endif
                                                                        <div class="flex-grow-1">
                                                                            <input type="hidden" name="delete_app_logo"
                                                                                id="delete_app_logo" value="0">
                                                                            <input type="file"
                                                                                name="{{ $item->key }}"
                                                                                id="{{ $item->key }}"
                                                                                class="form-control" accept="image/*">
                                                                            <small
                                                                                class="form-hint">{{ __('Format: PNG, JPG, JPEG, SVG. Maks 2MB.') }}</small>
                                                                        </div>
                                                                    </div>
                                                                @elseif($item->key === 'app_icon')
                                                                    <div class="d-flex align-items-center gap-3">
                                                                        @if ($item->value)
                                                                            <div class="border rounded p-2 bg-light d-flex align-items-center justify-content-center position-relative"
                                                                                style="width: 50px; height: 50px; overflow: hidden;"
                                                                                id="icon-preview-wrapper">
                                                                                <img src="{{ asset('storage/' . $item->value) }}"
                                                                                    alt="Icon"
                                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-icon btn-danger position-absolute top-0 end-0 m-0"
                                                                                    style="padding: 1px;"
                                                                                    onclick="deleteIconPreview()"
                                                                                    title="{{ __('Hapus Icon') }}">
                                                                                    <i class="ti ti-x fs-5"></i>
                                                                                </button>
                                                                            </div>
                                                                        @endif
                                                                        <div class="flex-grow-1">
                                                                            <input type="hidden" name="delete_app_icon"
                                                                                id="delete_app_icon" value="0">
                                                                            <input type="file"
                                                                                name="{{ $item->key }}"
                                                                                id="{{ $item->key }}"
                                                                                class="form-control"
                                                                                accept="image/x-icon,image/png,image/jpeg">
                                                                            <small
                                                                                class="form-hint">{{ __('Format: ICO, PNG. Maks 1MB.') }}</small>
                                                                        </div>
                                                                    </div>
                                                                @elseif(in_array($item->key, ['app_logo_width', 'app_logo_height']))
                                                                    <div class="input-group" style="max-width: 200px;">
                                                                        <input type="number" name="{{ $item->key }}"
                                                                            id="{{ $item->key }}"
                                                                            value="{{ $item->value }}"
                                                                            class="form-control" min="10"
                                                                            max="1000">
                                                                        <span class="input-group-text">px</span>
                                                                    </div>
                                                                @elseif($item->key === 'pagination_size')
                                                                    <select name="{{ $item->key }}"
                                                                        id="{{ $item->key }}" class="form-select">
                                                                        <option value="10"
                                                                            {{ $item->value == 10 ? 'selected' : '' }}>10
                                                                        </option>
                                                                        <option value="25"
                                                                            {{ $item->value == 25 ? 'selected' : '' }}>25
                                                                        </option>
                                                                        <option value="50"
                                                                            {{ $item->value == 50 ? 'selected' : '' }}>50
                                                                        </option>
                                                                        <option value="100"
                                                                            {{ $item->value == 100 ? 'selected' : '' }}>100
                                                                        </option>
                                                                    </select>
                                                                @elseif($item->key === 'timezone')
                                                                    <select name="{{ $item->key }}"
                                                                        id="{{ $item->key }}" class="form-select">
                                                                        @foreach (timezone_identifiers_list() as $tz)
                                                                            <option value="{{ $tz }}"
                                                                                {{ $item->value == $tz ? 'selected' : '' }}>
                                                                                {{ $tz }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                @elseif($item->key === 'locale')
                                                                    <select name="{{ $item->key }}"
                                                                        id="{{ $item->key }}" class="form-select">
                                                                        <option value="id"
                                                                            {{ $item->value == 'id' ? 'selected' : '' }}>
                                                                            {{ __('Bahasa Indonesia') }}</option>
                                                                        <option value="en"
                                                                            {{ $item->value == 'en' ? 'selected' : '' }}>
                                                                            {{ __('English') }}</option>
                                                                    </select>
                                                                @else
                                                                    <input type="text" name="{{ $item->key }}"
                                                                        id="{{ $item->key }}"
                                                                        value="{{ $item->value }}" class="form-control">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Form Action Footer -->
                            <div class="card-footer bg-light-subtle text-end px-4 py-3 border-top">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="ti ti-device-floppy me-2 fs-2"></i>
                                    {{ __('Simpan Pengaturan') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.deleteLogoPreview = function() {
            const wrapper = document.getElementById('logo-preview-wrapper');
            if (wrapper) {
                wrapper.remove();
            }
            const hiddenInput = document.getElementById('delete_app_logo');
            if (hiddenInput) {
                hiddenInput.value = '1';
            }
        };

        window.deleteIconPreview = function() {
            const wrapper = document.getElementById('icon-preview-wrapper');
            if (wrapper) {
                wrapper.remove();
            }
            const hiddenInput = document.getElementById('delete_app_icon');
            if (hiddenInput) {
                hiddenInput.value = '1';
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('settings-form');
            if (form) {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '{{ __('Menyimpan...') }}',
                        html: '{{ __('Mohon tunggu sebentar.') }}',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    try {
                        const formData = new FormData(form);
                        const response = await axios.post(form.action, formData);

                        if (response.data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '{{ __('Berhasil') }}',
                                text: response.data.message ||
                                    '{{ __('Pengaturan berhasil disimpan.') }}',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('Gagal') }}',
                                text: response.data.message ||
                                    '{{ __('Gagal menyimpan pengaturan.') }}'
                            });
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('Error') }}',
                            text: error.response?.data?.message ||
                                '{{ __('Terjadi kesalahan sistem.') }}'
                        });
                    }
                });
            }
        });
    </script>
@endpush

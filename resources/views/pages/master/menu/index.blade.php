@extends('layouts.app')

@section('title', __('Daftar Menu'))

@section('page-title', 'Menu')
@section('page-subtitle', __('Kelola data menu navigasi'))


@section('content')
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title">{{ __('Daftar Menu') }}</h3>
            <div class="btn-list">
                <button type="button" class="btn btn-sm btn-primary" onclick="MenuModule.create()">
                    <i class="ti ti-plus me-1"></i>
                    {{ __('Tambah') }}
                </button>
            </div>
        </div>
        <div class="card-body border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2 align-items-center">
                    <span class="text-muted">{{ __('Tampilkan') }}</span>
                    <select class="form-select form-select-sm w-auto" id="limit" onchange="MenuModule.list(true)">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span class="text-muted">{{ __('entri') }}</span>
                </div>
                <div class="ms-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" id="search" placeholder="{{ __('Cari...') }}"
                            onkeyup="MenuModule.list(true)">
                        <span class="input-group-text">
                            <i class="ti ti-search"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive" id="main_table">
            @include('pages.master.menu.list')
        </div>
    </div>

    @include('layouts.components.modal-lg')
@endsection

@push('scripts')
    @vite('resources/js/axios/menu.js')
@endpush

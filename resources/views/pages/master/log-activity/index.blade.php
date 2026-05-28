@extends('layouts.app')

@section('title', __('Log Aktivitas'))

@section('page-title', __('Log Aktivitas'))
@section('page-subtitle', __('Lihat dan filter aktivitas pengguna'))

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('Filter') }}</h3>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="date_from" class="form-label">{{ __('Dari Tanggal') }}</label>
                <input type="date" name="date_from" id="date_from" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">{{ __('Sampai Tanggal') }}</label>
                <input type="date" name="date_to" id="date_to" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="user_id" class="form-label">{{ __('Pengguna') }}</label>
                <select name="user_id" id="user_id" class="form-select">
                    <option value="">{{ __('Semua Pengguna') }}</option>
                    @foreach ($users ?? [] as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="activity" class="form-label">{{ __('Aktivitas') }}</label>
                <input type="text" name="activity" id="activity" class="form-control" placeholder="{{ __('Cari aktivitas...') }}">
            </div>
            <div class="col-12">
                <button class="btn btn-primary" onclick="LogActivityModule.list(true)">
                    <i class="ti ti-filter me-1"></i>
                    {{ __('Filter') }}
                </button>
                <button class="btn btn-secondary" onclick="LogActivityModule.resetFilter()">
                    <i class="ti ti-x me-1"></i>
                    {{ __('Reset') }}
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Daftar Log Aktivitas') }}</h3>
    </div>
    <div class="table-responsive" id="main_table">
        @include('pages.master.log-activity.list')
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/axios/log-activity.js')
@endpush

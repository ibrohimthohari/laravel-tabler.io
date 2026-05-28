@extends('layouts.app')

@section('title', __('Notifikasi'))

@section('page-title', __('Notifikasi'))
@section('page-subtitle', __('Lihat notifikasi sistem'))

@section('content')
<div class="card">
    <div class="card-body text-center py-5">
        <i class="ti ti-bell text-muted" style="font-size: 4rem;"></i>
        <h3 class="mt-3">{{ __('Halaman Notifikasi') }}</h3>
        <p class="text-muted">{{ __('Halaman ini sedang dalam pengembangan.') }}</p>
    </div>
</div>
@endsection

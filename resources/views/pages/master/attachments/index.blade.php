@extends('layouts.app')

@section('title', __('Lampiran'))

@section('page-title', __('Lampiran'))
@section('page-subtitle', __('Kelola file lampiran'))

@section('content')
<div class="card">
    <div class="card-body text-center py-5">
        <i class="ti ti-file text-muted" style="font-size: 4rem;"></i>
        <h3 class="mt-3">{{ __('Halaman Lampiran') }}</h3>
        <p class="text-muted">{{ __('Halaman ini sedang dalam pengembangan.') }}</p>
    </div>
</div>
@endsection

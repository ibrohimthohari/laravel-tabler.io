@extends('layouts.app')

@section('title', __('Komentar'))

@section('page-title', __('Komentar'))
@section('page-subtitle', __('Kelola komentar'))

@section('content')
<div class="card">
    <div class="card-body text-center py-5">
        <i class="ti ti-message text-muted" style="font-size: 4rem;"></i>
        <h3 class="mt-3">{{ __('Halaman Komentar') }}</h3>
        <p class="text-muted">{{ __('Halaman ini sedang dalam pengembangan.') }}</p>
    </div>
</div>
@endsection

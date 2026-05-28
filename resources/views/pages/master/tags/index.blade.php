@extends('layouts.app')

@section('title', __('Tag'))

@section('page-title', __('Tag'))
@section('page-subtitle', __('Kelola data tag'))

@section('content')
<div class="card">
    <div class="card-body text-center py-5">
        <i class="ti ti-tags text-muted" style="font-size: 4rem;"></i>
        <h3 class="mt-3">{{ __('Halaman Tag') }}</h3>
        <p class="text-muted">{{ __('Halaman ini sedang dalam pengembangan.') }}</p>
    </div>
</div>
@endsection

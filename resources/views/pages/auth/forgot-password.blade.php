<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Lupa Password') }} - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://rsms.me/">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <style>
        :root { --tblr-font-sans-serif: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        body { font-feature-settings: 'cv03', 'cv04', 'cv11'; }
    </style>
</head>
<body class="border-top-wide border-primary d-flex flex-column">
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <a href="{{ route('dashboard') }}" class="navbar-brand navbar-brand-autodark">
                    <span class="fs-1 fw-bold">{{ config('app.name', 'Laravel') }}</span>
                </a>
            </div>
            <div class="card card-md">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="ti ti-mail fs-1 text-muted"></i>
                    </div>
                    <h2 class="h2 text-center mb-3">{{ __('Lupa Password') }}</h2>
                    <p class="text-muted mb-4 text-center">{{ __('Masukkan email Anda dan kami akan mengirimkan tautan untuk mereset password.') }}</p>
                    <form action="{{ route('password.email') }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label required">{{ __('Email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="your@email.com" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="ti ti-mail me-2"></i>
                                {{ __('Kirim Tautan Reset') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center text-secondary mt-3">
                <a href="{{ route('login') }}" tabindex="-1">
                    <i class="ti ti-arrow-left me-1"></i>
                    {{ __('Kembali ke halaman login') }}
                </a>
            </div>
        </div>
    </div>
</body>
</html>

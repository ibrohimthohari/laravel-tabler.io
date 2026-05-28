<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Login') }} - {{ config('app.name', 'Laravel') }}</title>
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
                    <h2 class="h2 text-center mb-4">{{ __('Masuk ke Akun Anda') }}</h2>
                    <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label required">{{ __('Username / Email') }} </label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" placeholder="your username or email" autocomplete="off" required>
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label required">
                                {{ __('Password') }}
                            </label>
                            <div class="input-group input-group-flat">
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('Password') }}" autocomplete="off" required>
                                <span class="input-group-text">
                                    <a href="#" class="link-secondary password-toggle" title="{{ __('Show password') }}" data-target="password">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye-off d-none" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" /><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" /><path d="M3 3l18 18" /></svg>
                                    </a>
                                </span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                            <label class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                                <span class="form-check-label">{{ __('Ingat saya') }}</span>
                            </label>
                            <span class="form-label-description">
                                <a href="{{ route('password.request') }}">{{ __('Lupa password?') }}</a>
                            </span>
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100">{{ __('Masuk') }}</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center text-secondary mt-3">
                {{ __('Belum punya akun?') }}
                <a href="{{ route('register') }}" tabindex="-1">{{ __('Daftar') }}</a>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.password-toggle').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var target = document.getElementById(this.dataset.target);
                if (target) {
                    var isPassword = target.type === 'password';
                    target.type = isPassword ? 'text' : 'password';
                    this.querySelector('.icon-eye').classList.toggle('d-none');
                    this.querySelector('.icon-eye-off').classList.toggle('d-none');
                    this.title = isPassword ? '{{ __("Hide password") }}' : '{{ __("Show password") }}';
                }
            });
        });
    </script>
</body>
</html>

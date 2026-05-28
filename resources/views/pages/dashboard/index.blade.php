@extends('layouts.app')

@section('title', __('Dashboard'))

@section('page-title', __('Dashboard'))

@section('page-subtitle', __('Overview statistik sistem'))

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('Total Pengguna') }}</div>
                </div>
                <div class="h1 mb-3">{{ $totalUsers ?? 0 }}</div>
                <div class="d-flex mb-2 text-muted">
                    <span class="text-success">
                        <i class="ti ti-users me-1"></i>
                    </span>
                    <span>{{ __('Pengguna terdaftar') }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('Total Role') }}</div>
                </div>
                <div class="h1 mb-3">{{ $totalRoles ?? 0 }}</div>
                <div class="d-flex mb-2 text-muted">
                    <span class="text-info">
                        <i class="ti ti-shield me-1"></i>
                    </span>
                    <span>{{ __('Role tersedia') }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('Total Menu') }}</div>
                </div>
                <div class="h1 mb-3">{{ $totalMenus ?? 0 }}</div>
                <div class="d-flex mb-2 text-muted">
                    <span class="text-warning">
                        <i class="ti ti-menu-2 me-1"></i>
                    </span>
                    <span>{{ __('Menu tersedia') }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('Log Aktivitas') }}</div>
                </div>
                <div class="h1 mb-3">{{ $totalLogs ?? 0 }}</div>
                <div class="d-flex mb-2 text-muted">
                    <span class="text-danger">
                        <i class="ti ti-activity me-1"></i>
                    </span>
                    <span>{{ __('Total aktivitas') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row row-deck row-cards mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('Aktivitas Terbaru') }}</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped">
                        <thead>
                            <tr>
                                <th>{{ __('User') }}</th>
                                <th>{{ __('Aktivitas') }}</th>
                                <th>{{ __('Tanggal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs ?? [] as $log)
                            <tr>
                                <td>{{ $log->user->name ?? '-' }}</td>
                                <td>{{ $log->description ?? $log->activity }}</td>
                                <td>{{ formatDate($log->created_at, 'd/m/Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">{{ __('Belum ada aktivitas') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

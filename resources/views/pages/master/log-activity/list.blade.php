<table class="table table-vcenter card-table table-striped" id="datatable">
    <thead>
        <tr>
            <th class="w-1">{{ __('No') }}</th>
            <th>{{ __('Waktu') }}</th>
            <th>{{ __('Pengguna') }}</th>
            <th>{{ __('Aksi') }}</th>
            <th>{{ __('Model / ID') }}</th>
            <th>{{ __('IP / Perangkat') }}</th>
            <th>{{ __('Perubahan Data') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($logs ?? [] as $log)
            <tr>
                <td>{{ ($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration }}</td>
                <td>
                    <div class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</div>
                    <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                </td>
                <td>
                    @if ($log->user)
                        <strong>{{ $log->user->name }}</strong>
                        <div class="small text-muted">{{ $log->user->email }}</div>
                    @else
                        <span class="text-muted">System / Guest</span>
                    @endif
                </td>
                <td>
                    @if ($log->event === 'created')
                        <span class="badge bg-success text-white">{{ __('CREATED') }}</span>
                    @elseif ($log->event === 'updated')
                        <span class="badge bg-warning text-white">{{ __('UPDATED') }}</span>
                    @elseif ($log->event === 'deleted')
                        <span class="badge bg-danger text-white">{{ __('DELETED') }}</span>
                    @else
                        <span class="badge bg-secondary text-white">{{ strtoupper($log->event) }}</span>
                    @endif
                </td>
                <td>
                    <div class="font-weight-medium">{{ class_basename($log->reference_type) }}</div>
                    <div class="small text-muted">ID: {{ $log->reference_id }}</div>
                </td>
                <td>
                    <div><code>{{ $log->ip_address ?? '-' }}</code></div>
                    <small class="text-muted text-truncate d-inline-block" style="max-width: 150px;" title="{{ $log->user_agent }}">
                        {{ $log->user_agent }}
                    </small>
                </td>
                <td>
                    @if ($log->event === 'updated')
                        @if (!empty($log->changed_fields))
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0" style="font-size: 0.85em;">
                                    <thead>
                                        <tr class="bg-light">
                                            <th>Field</th>
                                            <th>Sebelum</th>
                                            <th>Sesudah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($log->changed_fields as $field)
                                            <tr>
                                                <td><code>{{ $field }}</code></td>
                                                <td class="text-danger">
                                                    {{ is_array($log->old_values[$field] ?? '') ? json_encode($log->old_values[$field]) : ($log->old_values[$field] ?? '-') }}
                                                </td>
                                                <td class="text-success">
                                                    {{ is_array($log->new_values[$field] ?? '') ? json_encode($log->new_values[$field]) : ($log->new_values[$field] ?? '-') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <span class="text-muted">Tidak ada perubahan data tercatat</span>
                        @endif
                    @elseif ($log->event === 'created')
                        <a href="javascript:void(0)" class="btn btn-xs btn-outline-primary py-0 px-2" onclick="$(this).next().toggleClass('d-none')">
                            {{ __('Lihat Data Baru') }}
                        </a>
                        <div class="d-none mt-1 p-2 bg-light rounded text-monospace" style="font-size: 0.85em; max-height: 200px; overflow-y: auto;">
                            <pre class="mb-0"><code>{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    @elseif ($log->event === 'deleted')
                        <a href="javascript:void(0)" class="btn btn-xs btn-outline-danger py-0 px-2" onclick="$(this).next().toggleClass('d-none')">
                            {{ __('Lihat Data Terhapus') }}
                        </a>
                        <div class="d-none mt-1 p-2 bg-light rounded text-monospace" style="font-size: 0.85em; max-height: 200px; overflow-y: auto;">
                            <pre class="mb-0"><code>{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">{{ __('Tidak ada data') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

@if ($logs->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between border-top-0">
        <p class="m-0 text-muted">
            {{ __('Menampilkan :from sampai :to dari :total entri', [
                'from' => $logs->firstItem() ?: 0,
                'to' => $logs->lastItem() ?: 0,
                'total' => $logs->total()
            ]) }}
        </p>
        <ul class="pagination m-0 ms-auto">
            {{-- Previous Page Link --}}
            @if ($logs->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="LogActivityModule.changePage({{ $logs->currentPage() - 1 }})">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
                @if ($page == $logs->currentPage())
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">{{ $page }}</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="LogActivityModule.changePage({{ $page }})">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($logs->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="LogActivityModule.changePage({{ $logs->currentPage() + 1 }})">
                        <i class="ti ti-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" aria-disabled="true">
                        <i class="ti ti-chevron-right"></i>
                    </a>
                </li>
            @endif
        </ul>
    </div>
@endif

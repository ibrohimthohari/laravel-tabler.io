<table class="table table-vcenter card-table table-striped" id="datatable">
    <thead>
        <tr>
            <th class="w-1">{{ __('No') }}</th>
            <th>{{ __('Aksi') }}</th>
            <th>{{ __('Nama Level') }}</th>
            <th>{{ __('Kode') }}</th>
            <th>{{ __('Deskripsi') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($levels ?? [] as $level)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <button type="button" class="btn btn-sm btn-primary" onclick="LevelModule.edit('{{ encrypt($level->id) }}')">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="LevelModule.destroy('{{ encrypt($level->id) }}')">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
                <td>{{ $level->name }}</td>
                <td><code>{{ $level->code ?? '-' }}</code></td>
                <td>{{ Str::limit($level->description ?? '-', 50) }}</td>
                <td>
                    @if ($level->is_active ?? true)
                        <span class="badge bg-success text-white">{{ __('Aktif') }}</span>
                    @else
                        <span class="badge bg-danger text-white">{{ __('Nonaktif') }}</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">{{ __('Tidak ada data') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
@if ($levels->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between border-top-0">
        <p class="m-0 text-muted">
            {{ __('Menampilkan :from sampai :to dari :total entri', [
                'from' => $levels->firstItem() ?: 0,
                'to' => $levels->lastItem() ?: 0,
                'total' => $levels->total()
            ]) }}
        </p>
        <ul class="pagination m-0 ms-auto">
            {{-- Previous Page Link --}}
            @if ($levels->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="LevelModule.changePage({{ $levels->currentPage() - 1 }})">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($levels->getUrlRange(max(1, $levels->currentPage() - 2), min($levels->lastPage(), $levels->currentPage() + 2)) as $page => $url)
                @if ($page == $levels->currentPage())
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">{{ $page }}</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="LevelModule.changePage({{ $page }})">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($levels->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="LevelModule.changePage({{ $levels->currentPage() + 1 }})">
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

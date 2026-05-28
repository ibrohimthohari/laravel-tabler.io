<table class="table table-vcenter card-table table-striped" id="datatable">
    <thead>
        <tr>
            <th class="w-1">{{ __('No') }}</th>
            <th>{{ __('Aksi') }}</th>
            <th>{{ __('Nama Role') }}</th>
            <th>{{ __('Level') }}</th>
            <th>{{ __('Jumlah User') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($roles ?? [] as $role)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <button type="button" class="btn btn-sm btn-primary" onclick="RoleModule.edit('{{ encrypt($role->id) }}')">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="RoleModule.destroy('{{ encrypt($role->id) }}')">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
                <td>{{ $role->name }}</td>
                <td>{{ $role->level->name ?? '-' }}</td>
                <td>{{ $role->users_count ?? ($role->users->count() ?? 0) }}</td>
                <td>
                    @if ($role->is_active ?? true)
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
@if ($roles->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between border-top-0">
        <p class="m-0 text-muted">
            {{ __('Menampilkan :from sampai :to dari :total entri', [
                'from' => $roles->firstItem() ?: 0,
                'to' => $roles->lastItem() ?: 0,
                'total' => $roles->total()
            ]) }}
        </p>
        <ul class="pagination m-0 ms-auto">
            {{-- Previous Page Link --}}
            @if ($roles->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="RoleModule.changePage({{ $roles->currentPage() - 1 }})">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($roles->getUrlRange(max(1, $roles->currentPage() - 2), min($roles->lastPage(), $roles->currentPage() + 2)) as $page => $url)
                @if ($page == $roles->currentPage())
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">{{ $page }}</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="RoleModule.changePage({{ $page }})">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($roles->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="RoleModule.changePage({{ $roles->currentPage() + 1 }})">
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

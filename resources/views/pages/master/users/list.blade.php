<table class="table table-vcenter card-table table-striped" id="datatable">
    <thead>
        <tr>
            <th class="w-1">{{ __('No') }}</th>
            <th>{{ __('Aksi') }}</th>
            <th>{{ __('Nama') }}</th>
            <th>{{ __('Email') }}</th>
            <th>{{ __('Role') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users ?? [] as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <button type="button" class="btn btn-sm btn-primary"
                            onclick="UserModule.edit('{{ encrypt($user->id) }}')">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger"
                            onclick="UserModule.destroy('{{ encrypt($user->id) }}')">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @if ($user->role)
                        <span class="badge bg-primary text-white me-1">{{ $user->role->name }}</span>
                    @endif
                </td>
                <td>
                    @if ($user->is_active ?? true)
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
@if ($users->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between border-top-0">
        <p class="m-0 text-muted">
            {{ __('Menampilkan :from sampai :to dari :total entri', [
                'from' => $users->firstItem() ?: 0,
                'to' => $users->lastItem() ?: 0,
                'total' => $users->total(),
            ]) }}
        </p>
        <ul class="pagination m-0 ms-auto">
            {{-- Previous Page Link --}}
            @if ($users->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)"
                        onclick="UserModule.changePage({{ $users->currentPage() - 1 }})">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                @if ($page == $users->currentPage())
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">{{ $page }}</a>
                    </li>
                @else
                    <li class="page-item"><a class="page-link" href="javascript:void(0)"
                            onclick="UserModule.changePage({{ $page }})">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($users->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)"
                        onclick="UserModule.changePage({{ $users->currentPage() + 1 }})">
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

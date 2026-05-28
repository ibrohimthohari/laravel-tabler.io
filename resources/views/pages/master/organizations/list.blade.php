<table class="table table-vcenter card-table table-striped" id="datatable">
    <thead>
        <tr>
            <th class="w-1">{{ __('No') }}</th>
            <th>{{ __('Aksi') }}</th>
            <th>{{ __('Nama') }}</th>
            <th>{{ __('Kode') }}</th>
            <th>{{ __('Alamat') }}</th>
            <th>{{ __('Telepon') }}</th>
            <th>{{ __('Email') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($organizations ?? [] as $organization)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <button type="button" class="btn btn-sm btn-primary"
                            onclick="OrganizationModule.edit('{{ encrypt($organization->id) }}')">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger"
                            onclick="OrganizationModule.destroy('{{ encrypt($organization->id) }}')">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
                <td>{{ $organization->name }}</td>
                <td>{{ $organization->code ?? '-' }}</td>
                <td>{{ $organization->address ?? '-' }}</td>
                <td>{{ $organization->phone ?? '-' }}</td>
                <td>{{ $organization->email ?? '-' }}</td>
                <td>
                    @if ($organization->is_active ?? true)
                        <span class="badge bg-success text-white">{{ __('Aktif') }}</span>
                    @else
                        <span class="badge bg-danger text-white">{{ __('Nonaktif') }}</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center text-muted">{{ __('Tidak ada data') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
@if ($organizations->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between border-top-0">
        <p class="m-0 text-muted">
            {{ __('Menampilkan :from sampai :to dari :total entri', [
                'from' => $organizations->firstItem() ?: 0,
                'to' => $organizations->lastItem() ?: 0,
                'total' => $organizations->total()
            ]) }}
        </p>
        <ul class="pagination m-0 ms-auto">
            {{-- Previous Page Link --}}
            @if ($organizations->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="OrganizationModule.changePage({{ $organizations->currentPage() - 1 }})">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($organizations->getUrlRange(max(1, $organizations->currentPage() - 2), min($organizations->lastPage(), $organizations->currentPage() + 2)) as $page => $url)
                @if ($page == $organizations->currentPage())
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">{{ $page }}</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="OrganizationModule.changePage({{ $page }})">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($organizations->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="OrganizationModule.changePage({{ $organizations->currentPage() + 1 }})">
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

<table class="table table-vcenter card-table table-striped" id="datatable">
    <thead>
        <tr>
            <th class="w-1">{{ __('No') }}</th>
            <th>{{ __('Aksi') }}</th>
            <th>{{ __('Nama Menu') }}</th>
            <th>{{ __('Route') }}</th>
            <th>{{ __('Icon') }}</th>
            <th>{{ __('Parent') }}</th>
            <th>{{ __('Urutan') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($menus ?? [] as $menu)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <button type="button" class="btn btn-sm btn-primary"
                            onclick="MenuModule.edit('{{ encrypt($menu->id) }}')">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger"
                            onclick="MenuModule.destroy('{{ encrypt($menu->id) }}')">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
                <td>
                    @php
                        $indent = ($menu->menu_level - 1) * 20;
                    @endphp
                    <div style="margin-left: {{ $indent }}px; display: inline-block;">
                        @if ($menu->icon)
                            <i class="ti ti-{{ $menu->icon }} me-1 text-muted"></i>
                        @else
                            <i class="ti ti-circle me-1 text-muted" style="font-size: 0.5em;"></i>
                        @endif
                        {{ $menu->name }}
                    </div>
                </td>
                <td><code>{{ $menu->route ?: ($menu->url ?: '-') }}</code></td>
                <td><code>{{ $menu->icon ?: '-' }}</code></td>
                <td>{{ $menu->parent->name ?? '-' }}</td>
                <td>{{ $menu->sort ?? 0 }}</td>
                <td>
                    @if ($menu->active)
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
@if ($menus->hasPages())
    <div class="card-footer d-flex align-items-center justify-content-between border-top-0">
        <p class="m-0 text-muted">
            {{ __('Menampilkan :from sampai :to dari :total entri', [
                'from' => $menus->firstItem() ?: 0,
                'to' => $menus->lastItem() ?: 0,
                'total' => $menus->total()
            ]) }}
        </p>
        <ul class="pagination m-0 ms-auto">
            {{-- Previous Page Link --}}
            @if ($menus->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="MenuModule.changePage({{ $menus->currentPage() - 1 }})">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($menus->getUrlRange(max(1, $menus->currentPage() - 2), min($menus->lastPage(), $menus->currentPage() + 2)) as $page => $url)
                @if ($page == $menus->currentPage())
                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">{{ $page }}</a></li>
                @else
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="MenuModule.changePage({{ $page }})">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($menus->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0)" onclick="MenuModule.changePage({{ $menus->currentPage() + 1 }})">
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

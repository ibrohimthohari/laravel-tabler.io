@props(['item' => [], 'level' => 1])
@php
    $children = $item->child;
    $hasChildren = $children && $children->count() > 0;

    $isActive = isMenuActive($item);
    $link = $hasChildren ? '#sidebar-menu-' . ($item['id'] ?? uniqid()) : menuUrl($item);
@endphp

@if ($level === 1)
    {{-- Level 1 --}}
    <li class="nav-item {{ $hasChildren ? 'dropdown' : '' }} {{ $isActive ? 'active' : '' }}">
        <a class="nav-link {{ $hasChildren ? 'dropdown-toggle' : '' }}" href="{{ $link }}"
            @if ($hasChildren) data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="{{ $isActive ? 'true' : 'false' }}" @endif>

            @if (!empty($item['icon']))
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <i class="ti ti-{{ $item['icon'] }}"></i>
                </span>
            @endif

            <span class="nav-link-title">{{ menuLabel($item) }}</span>
        </a>

        @if ($hasChildren)
            <div class="dropdown-menu {{ $isActive ? 'show' : '' }}">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        @foreach ($children as $child)
                            <x-menu.sidebar-item :item="$child" :level="$level + 1" />
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </li>
@else
    {{-- Level 2+ --}}
    @if ($hasChildren)
        <div class="dropend">
            <a class="dropdown-item dropdown-toggle {{ $isActive ? 'active' : '' }}" href="{{ $link }}"
                data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                aria-expanded="{{ $isActive ? 'true' : 'false' }}">
                @if (!empty($item['icon']))
                    <span class="nav-link-icon me-2">
                        <i class="ti ti-{{ $item['icon'] }}"></i>
                    </span>
                @endif
                {{ menuLabel($item) }}
            </a>
            <div class="dropdown-menu {{ $isActive ? 'show' : '' }}">
                @foreach ($children as $child)
                    <x-menu.sidebar-item :item="$child" :level="$level + 1" />
                @endforeach
            </div>
        </div>
    @else
        <a class="dropdown-item {{ $isActive ? 'active' : '' }}" href="{{ $link }}">
            @if (!empty($item['icon']))
                <span class="nav-link-icon me-2">
                    <i class="ti ti-{{ $item['icon'] }}"></i>
                </span>
            @endif
            {{ menuLabel($item) }}
        </a>
    @endif
@endif

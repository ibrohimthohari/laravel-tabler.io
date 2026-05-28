<div class="card {{ $class ?? '' }}">
    @if(isset($header))
        <div class="card-header">
            <h3 class="card-title">{{ $header }}</h3>
            @if(isset($actions))
                <div class="card-actions">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
    @if(isset($footer))
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-vcenter card-table {{ $class ?? '' }}" id="{{ $id ?? 'dataTable' }}">
        <thead>
            <tr>
                {{ $thead ?? $head ?? '' }}
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>

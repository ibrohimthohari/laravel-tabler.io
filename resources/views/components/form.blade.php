<form action="{{ $action ?? '#' }}" method="{{ isset($method) && strtoupper($method) == 'GET' ? 'GET' : 'POST' }}" class="{{ $class ?? '' }}" id="{{ $id ?? 'form' }}" {{ $attributes }}>
    @if(!isset($method) || strtoupper($method) !== 'GET')
        @csrf
    @endif
    
    @if(isset($method) && !in_array(strtoupper($method), ['GET', 'POST']))
        @method($method)
    @endif
    
    {{ $slot }}
</form>

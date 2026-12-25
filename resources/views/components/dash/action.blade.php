{{-- A button that changes something: a small form of its own. `values` are sent with it.
     `confirm` asks first: ['title' => ..., 'text' => ..., 'yes' => ..., 'danger' => true]. --}}
@props(['action', 'method' => 'post', 'values' => [], 'confirm' => null])

<form method="post" action="{{ $action }}" data-ajax @if ($confirm) data-confirm="{{ json_encode($confirm) }}" @endif class="contents">
    @csrf
    @method($method)
    @foreach ($values as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    <button type="submit" {{ $attributes->class('btn') }}>{{ $slot }}</button>
</form>

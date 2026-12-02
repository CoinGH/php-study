@props(['messages'])

@if ($messages)
    <ul class="errors">
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif

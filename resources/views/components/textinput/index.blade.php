@props(['label' => 'no label set'])

<label for {{ $label }}>{{ $label }}</label>
<input type="text" id="{{ $label }}" placeholder="here comes your text">


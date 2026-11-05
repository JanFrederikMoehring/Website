@props(['name'])

@error($name)
    <p>{{ $errors->first($name) }}</p>
@enderror

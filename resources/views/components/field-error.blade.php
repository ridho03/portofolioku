@props(['name'])

@error($name)
    @php($errorId = $attributes->get('id') ?? $name.'-error')
    <p
        id="{{ $errorId }}"
        {{ $attributes->except('id')->class(['field-error', 'admin-field-error']) }}
        role="alert"
    >
        {{ $message }}
    </p>
@enderror

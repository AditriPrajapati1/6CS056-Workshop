@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div class="form-group {{ $errors->has($name) ? 'has-error' : '' }}">

    <label for="{{ $name }}">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
        {{ $attributes }}
    >

    @error($name)
        <p class="field-error" role="alert">
            {{ $message }}
        </p>
    @enderror

</div>
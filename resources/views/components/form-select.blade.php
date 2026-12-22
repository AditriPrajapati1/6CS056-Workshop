@props([
    'name',
    'label'
])

<div class="form-group {{ $errors->has($name) ? 'has-error' : '' }}">

    <label for="{{ $name }}">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
        {{ $attributes }}
    >
        {{ $slot }}
    </select>

    @error($name)
        <p class="field-error" role="alert">
            {{ $message }}
        </p>
    @enderror

</div>
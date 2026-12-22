@props([
    'name',
    'label',
    'value' => ''
])

<div class="form-group {{ $errors->has($name) ? 'has-error' : '' }}">

    <label for="{{ $name }}">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="field-error" role="alert">
            {{ $message }}
        </p>
    @enderror

</div>

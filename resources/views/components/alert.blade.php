{{-- Success message --}}
@if (session()->has('success'))
    <div class="alert alert-success" role="status">
        <span class="alert-indicator" aria-hidden="true">✓</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

{{-- Error message --}}
@if (session()->has('error'))
    <div class="alert alert-error" role="alert">
        <span class="alert-indicator" aria-hidden="true">!</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- Validation errors --}}
@if ($errors->any())
    <div class="alert alert-error validation-summary" role="alert">
        <strong>Please correct the following errors:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

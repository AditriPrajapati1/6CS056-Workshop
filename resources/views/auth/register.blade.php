<x-layouts.app title="Create Account">

    <div class="auth-page">
        <div class="auth-card">

            <div class="auth-heading">
                <p class="page-eyebrow">TRAINING INSTITUTE</p>
                <h1>Create your account</h1>
                <p>Enter your details to register for the management portal.</p>
            </div>

            @if($errors->any())
                <div class="auth-error-box" role="alert">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Full name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        pattern="[\p{L}\p{M}]+(?:[ '\-][\p{L}\p{M}]+)*"
                        maxlength="255"
                        autocomplete="name"
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                        required
                    >
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="name@example.com"
                        maxlength="255"
                        autocomplete="email"
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        required
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter your phone number"
                        inputmode="numeric"
                        pattern="[0-9 +\-]{7,20}"
                        maxlength="20"
                        autocomplete="tel"
                        aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                        required
                    >
                    @error('phone')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Address <span class="search-hint">(Optional)</span></label>
                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter your address"
                        maxlength="500"
                        rows="3"
                        aria-invalid="{{ $errors->has('address') ? 'true' : 'false' }}"
                    >{{ old('address') }}</textarea>
                    @error('address')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of birth <span class="search-hint">(Optional)</span></label>
                    <input
                        type="date"
                        id="date_of_birth"
                        name="date_of_birth"
                        value="{{ old('date_of_birth') }}"
                        max="{{ now()->toDateString() }}"
                        aria-invalid="{{ $errors->has('date_of_birth') ? 'true' : 'false' }}"
                    >
                    @error('date_of_birth')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password (minimum 8 characters)"
                        minlength="8"
                        maxlength="255"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Enter your password again"
                        minlength="8"
                        maxlength="255"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Create account
                </button>
            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
            </p>

        </div>
    </div>

</x-layouts.app>

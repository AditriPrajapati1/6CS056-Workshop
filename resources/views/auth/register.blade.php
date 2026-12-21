<x-layouts.app title="Register">

    <div class="form-card">

        <h1>Create an Account</h1>

        <p>Register to access the Training Institute application.</p>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    pattern="[\p{L}\p{M}]+(?:[ '\-][\p{L}\p{M}]+)*"
                    maxlength="255"
                    autocomplete="name"
                    aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                    @if($errors->has('name')) aria-describedby="name-error" @endif
                    required
                >

                @error('name')
                    <p class="field-error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="255"
                    autocomplete="email"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @if($errors->has('email')) aria-describedby="email-error" @endif
                    required
                >

                @error('email')
                    <p class="field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    inputmode="numeric"
                    pattern="[0-9 +\-]{7,20}"
                    maxlength="20"
                    autocomplete="tel"
                    aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                    @if($errors->has('phone')) aria-describedby="phone-error" @endif
                    required
                >

                @error('phone')
                    <p class="field-error" id="phone-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="address">Address (optional)</label>
                <textarea
                    id="address"
                    name="address"
                    maxlength="500"
                    aria-invalid="{{ $errors->has('address') ? 'true' : 'false' }}"
                    @if($errors->has('address')) aria-describedby="address-error" @endif
                >{{ old('address') }}</textarea>
                @error('address')
                    <p class="field-error" id="address-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth (optional)</label>
                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    max="{{ now()->toDateString() }}"
                    aria-invalid="{{ $errors->has('date_of_birth') ? 'true' : 'false' }}"
                    @if($errors->has('date_of_birth')) aria-describedby="dob-error" @endif
                >
                @error('date_of_birth')
                    <p class="field-error" id="dob-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    maxlength="255"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    maxlength="255"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>

</x-layouts.app>

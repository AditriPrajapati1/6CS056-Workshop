<form
    method="POST"
    action="{{ isset($student)
        ? Illuminate\Support\Facades\URL::signedRoute('students.update', ['student' => $student])
        : route('students.store') }}"
>

    @csrf

    @if(isset($student))
        @method('PUT')
    @endif

    {{-- Student Name --}}
    <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">

        <label for="name">Name</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $student->name ?? '') }}"
            maxlength="255"
            required
        >

        @error('name')
            <p class="field-error" role="alert">
                {{ $message }}
            </p>
        @enderror

    </div>

    {{-- Email --}}
    <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">

        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $student->email ?? '') }}"
            maxlength="255"
            required
        >

        @error('email')
            <p class="field-error" role="alert">
                {{ $message }}
            </p>
        @enderror

    </div>

    {{-- Phone --}}
    <div class="form-group {{ $errors->has('phone') ? 'has-error' : '' }}">

        <label for="phone">Phone</label>

        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $student->phone ?? '') }}"
            inputmode="numeric"
            pattern="[0-9 +\-]{7,20}"
            maxlength="20"
            required
        >

        @error('phone')
            <p class="field-error" role="alert">
                {{ $message }}
            </p>
        @enderror

    </div>

    {{-- Address --}}
    <div class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">

        <label for="address">Address</label>

        <textarea
            id="address"
            name="address"
        >{{ old('address', $student->address ?? '') }}</textarea>

        @error('address')
            <p class="field-error" role="alert">
                {{ $message }}
            </p>
        @enderror

    </div>

    {{-- Date of Birth --}}
    <div class="form-group {{ $errors->has('date_of_birth') ? 'has-error' : '' }}">

        <label for="date_of_birth">Date of Birth</label>

        <input
            type="date"
            id="date_of_birth"
            name="date_of_birth"
            max="{{ now()->toDateString() }}"
            value="{{ old(
                'date_of_birth',
                isset($student) && $student->date_of_birth
                    ? $student->date_of_birth->format('Y-m-d')
                    : ''
            ) }}"
        >

        @error('date_of_birth')
            <p class="field-error" role="alert">
                {{ $message }}
            </p>
        @enderror

    </div>

    {{-- Form Buttons --}}
    <div class="form-actions">

        <button type="submit" class="btn btn-success">
            {{ isset($student) ? 'Update Student' : 'Create Student' }}
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </div>

</form>
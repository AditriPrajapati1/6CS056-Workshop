
<style>
    .student-form .is-invalid {
        border: 1px solid #dc2626 !important;
        outline: none;
    }

    .student-form .is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    .student-form .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
        margin-bottom: 10px;
    }
</style>

<form
    class="student-form"
    method="POST"
    action="{{ isset($student)
        ? route('students.update', $student)
        : route('students.store') }}"
>
    @csrf

    @if(isset($student))
        @method('PUT')
    @endif

    <div>
        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $student->name ?? '') }}"
            class="@error('name') is-invalid @enderror"
        >
        @error('name')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $student->email ?? '') }}"
            class="@error('email') is-invalid @enderror"
        >
        @error('email')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone">Phone</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $student->phone ?? '') }}"
            class="@error('phone') is-invalid @enderror"
        >
        @error('phone')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="address">Address</label>
        <textarea
            id="address"
            name="address"
            class="@error('address') is-invalid @enderror"
        >{{ old('address', $student->address ?? '') }}</textarea>
        @error('address')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="date_of_birth">Date of Birth</label>
        <input
            type="date"
            id="date_of_birth"
            name="date_of_birth"
            value="{{ old(
                'date_of_birth',
                isset($student) && $student->date_of_birth
                    ? $student->date_of_birth->format('Y-m-d')
                    : ''
            ) }}"
            class="@error('date_of_birth') is-invalid @enderror"
        >
        @error('date_of_birth')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-success">
            {{ isset($student) ? 'Update Student' : 'Create Student' }}
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</form>

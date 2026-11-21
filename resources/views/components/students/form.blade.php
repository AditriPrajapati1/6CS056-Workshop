<form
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
        >

        @error('name')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $student->email ?? '') }}"
        >

        @error('email')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone">Phone</label>

        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $student->phone ?? '') }}"
        >

        @error('phone')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="address">Address</label>

        <textarea
            id="address"
            name="address"
        >{{ old('address', $student->address ?? '') }}</textarea>

        @error('address')
            <p>{{ $message }}</p>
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
        >

        @error('date_of_birth')
            <p>{{ $message }}</p>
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
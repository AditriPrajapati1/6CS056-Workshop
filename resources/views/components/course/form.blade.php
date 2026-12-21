<form
    method="POST"
    action="{{ isset($course)
        ? Illuminate\Support\Facades\URL::signedRoute('courses.update', ['course' => $course])
        : route('courses.store') }}"
>

    @csrf

    @if(isset($course))
        @method('PUT')
    @endif

    {{-- Course Name --}}
    <div>
        <label for="name">Course Name</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $course->name ?? '') }}"
            maxlength="255"
            required
        >

        @error('name')
            <p>{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label for="description">Description</label>

        <textarea
            id="description"
            name="description"
            maxlength="2000"
        >{{ old('description', $course->description ?? '') }}</textarea>

        @error('description')
            <p>{{ $message }}</p>
        @enderror
    </div>

    {{-- Duration --}}
    <div>
        <label for="duration_weeks">Duration (Weeks)</label>

        <input
            type="number"
            id="duration_weeks"
            name="duration_weeks"
            min="1"
            max="520"
            value="{{ old('duration_weeks', $course->duration_weeks ?? '') }}"
            required
        >

        @error('duration_weeks')
            <p>{{ $message }}</p>
        @enderror
    </div>

    {{-- Fee --}}
    <div>
        <label for="fee">Course Fee</label>

        <input
            type="number"
            id="fee"
            name="fee"
            min="0"
            max="9999999"
            step="0.01"
            value="{{ old('fee', $course->fee ?? '') }}"
            required
        >

        @error('fee')
            <p>{{ $message }}</p>
        @enderror
    </div>

    {{-- Difficulty --}}
    <div>
        <label for="difficulty">Difficulty</label>

        <select id="difficulty" name="difficulty" required>

            <option value="">Select Difficulty</option>

            <option
                value="easy"
                {{ old('difficulty', $course->difficulty ?? '') == 'easy' ? 'selected' : '' }}
            >
                Easy
            </option>

            <option
                value="medium"
                {{ old('difficulty', $course->difficulty ?? '') == 'medium' ? 'selected' : '' }}
            >
                Medium
            </option>

            <option
                value="hard"
                {{ old('difficulty', $course->difficulty ?? '') == 'hard' ? 'selected' : '' }}
            >
                Hard
            </option>

        </select>

        @error('difficulty')
            <p>{{ $message }}</p>
        @enderror
    </div>

    {{-- Active Status --}}
    <div>
        <label for="is_active">Course Status</label>

        <select id="is_active" name="is_active" required>

            <option
                value="1"
                {{ old('is_active', isset($course) ? (int) $course->is_active : 1) == 1 ? 'selected' : '' }}
            >
                Active
            </option>

            <option
                value="0"
                {{ old('is_active', isset($course) ? (int) $course->is_active : 1) == 0 ? 'selected' : '' }}
            >
                Inactive
            </option>

        </select>

        @error('is_active')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">

    <button type="submit" class="btn btn-success">
        {{ isset($course) ? 'Update Course' : 'Create Course' }}
    </button>

    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
        Cancel
    </a>

    </div>

</form>
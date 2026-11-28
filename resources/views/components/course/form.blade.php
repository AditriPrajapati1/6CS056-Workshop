
<style>
    .course-form .is-invalid {
        border: 1px solid #dc2626 !important;
        outline: none;
    }

    .course-form .is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    .course-form .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
        margin-bottom: 10px;
    }
</style>

<form
    class="course-form"
    method="POST"
    action="{{ isset($course)
        ? route('courses.update', $course)
        : route('courses.store') }}"
>
    @csrf

    @if(isset($course))
        @method('PUT')
    @endif

    <div>
        <label for="name">Course Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $course->name ?? '') }}"
            class="@error('name') is-invalid @enderror"
        >
        @error('name')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            class="@error('description') is-invalid @enderror"
        >{{ old('description', $course->description ?? '') }}</textarea>
        @error('description')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="duration_weeks">Duration (Weeks)</label>
        <input
            type="number"
            id="duration_weeks"
            name="duration_weeks"
            min="1"
            step="1"
            value="{{ old('duration_weeks', $course->duration_weeks ?? '') }}"
            class="@error('duration_weeks') is-invalid @enderror"
        >
        @error('duration_weeks')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="fee">Course Fee</label>
        <input
            type="number"
            id="fee"
            name="fee"
            min="0"
            step="0.01"
            value="{{ old('fee', $course->fee ?? '') }}"
            class="@error('fee') is-invalid @enderror"
        >
        @error('fee')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty">Difficulty</label>
        <select
            id="difficulty"
            name="difficulty"
            class="@error('difficulty') is-invalid @enderror"
        >
            <option value="">Select Difficulty</option>

            <option value="easy"
                {{ old('difficulty', $course->difficulty ?? '') == 'easy' ? 'selected' : '' }}>
                Easy
            </option>

            <option value="medium"
                {{ old('difficulty', $course->difficulty ?? '') == 'medium' ? 'selected' : '' }}>
                Medium
            </option>

            <option value="hard"
                {{ old('difficulty', $course->difficulty ?? '') == 'hard' ? 'selected' : '' }}>
                Hard
            </option>
        </select>
        @error('difficulty')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="is_active">Course Status</label>
        <select
            id="is_active"
            name="is_active"
            class="@error('is_active') is-invalid @enderror"
        >
            <option value="1"
                {{ old('is_active', isset($course) ? (int) $course->is_active : 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ old('is_active', isset($course) ? (int) $course->is_active : 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>
        </select>
        @error('is_active')
            <p class="error-message">{{ $message }}</p>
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

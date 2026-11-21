<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Add New Course
    </a>

    @if($courses->count())

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($courses as $course)

                        <tr>

                            <td>{{ $course->id }}</td>

                            <td>{{ $course->name }}</td>

                            <td>{{ $course->duration_weeks }} weeks</td>

                            <td>{{ number_format((float) $course->fee, 2) }}</td>

                            <td>{{ ucfirst($course->difficulty) }}</td>

                            <td>
                                @if($course->is_active)
                                    <span style="color: green; font-weight: bold;">
                                        Active
                                    </span>
                                @else
                                    <span style="color: red; font-weight: bold;">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="actions">

                                <a
                                    href="{{ route('courses.show', $course) }}"
                                    class="btn btn-primary"
                                >
                                    View
                                </a>

                                <a
                                    href="{{ route('courses.edit', $course) }}"
                                    class="btn btn-warning"
                                >
                                    Edit
                                </a>

                                <x-delete-form
                                    action="{{ route('courses.destroy', $course) }}"
                                />

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <p>No courses found. Click Add New Course to create your first course.</p>

    @endif

</x-layouts.app>
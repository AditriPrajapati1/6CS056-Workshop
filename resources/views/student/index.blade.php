<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        Add New Student
    </a>

    @if($students->count())

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($students as $student)

                        <tr>

                            <td>{{ $student->id }}</td>

                            <td>{{ $student->name }}</td>

                            <td>{{ $student->email }}</td>

                            <td>{{ $student->phone }}</td>

                            <td class="actions">

                                <a
                                    href="{{ route('students.show', $student) }}"
                                    class="btn btn-primary"
                                >
                                    View
                                </a>

                                <a
                                    href="{{ route('students.edit', $student) }}"
                                    class="btn btn-warning"
                                >
                                    Edit
                                </a>

                                <x-delete-form
                                    action="{{ route('students.destroy', $student) }}"
                                />

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <p>No students found. Click Add New Student to create your first student.</p>

    @endif

</x-layouts.app>
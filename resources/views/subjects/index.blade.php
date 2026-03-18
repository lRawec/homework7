<h1>My Subjects</h1>
<a href="{{ route('subjects.create') }}">Add New Subject</a><br><br>

@foreach($subjects as $subject)
    <strong>{{ $subject->name }}</strong><br>
    <a href="{{ route('subjects.show', $subject) }}">View Grades & Activities</a><br>
    <a href="{{ route('subjects.edit', $subject) }}">Edit Subject Name</a><br>
    <form action="{{ route('subjects.destroy', $subject) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete Subject</button>
    </form>
    <br><br>
@endforeach
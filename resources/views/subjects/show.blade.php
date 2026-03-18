<h1>Activities and Grades for: {{ $subject->name }}</h1>
<a href="{{ route('subjects.index') }}">Back to Subjects</a><br><br>

<a href="{{ route('activities.create', $subject) }}">Add New Activity</a><br><br>

@foreach($subject->activities as $activity)
    <strong>Type:</strong> {{ $activity->type }}<br>
    <strong>Grade:</strong> {{ $activity->grade }}<br>
    <strong>Date:</strong> {{ $activity->date }}<br>
    <strong>Note:</strong> {{ $activity->note }}<br>
    <a href="{{ route('activities.edit', $activity) }}">Edit Activity</a><br>
    <form action="{{ route('activities.destroy', $activity) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete Activity</button>
    </form>
    <br><br>
@endforeach
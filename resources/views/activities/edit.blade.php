<h1>Edit Activity</h1>
<form action="{{ route('activities.update', $activity) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Type of Activity:</label><br>
    <input type="text" name="type" value="{{ $activity->type }}" required><br><br>

    <label>Grade:</label><br>
    <input type="number" step="0.01" name="grade" value="{{ $activity->grade }}" required><br><br>

    <label>Date:</label><br>
    <input type="date" name="date" value="{{ $activity->date }}" required><br><br>

    <label>Note (Optional):</label><br>
    <textarea name="note">{{ $activity->note }}</textarea><br><br>

    <button type="submit">Update Activity</button>
</form>
<br>
<a href="{{ route('subjects.show', $activity->subject_id) }}">Cancel</a>
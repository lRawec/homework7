<h1>Add Activity for {{ $subject->name }}</h1>
<form action="{{ route('activities.store', $subject) }}" method="POST">
    @csrf
    <label>Type of Activity (e.g., Homework, Midterm):</label><br>
    <input type="text" name="type" required><br><br>

    <label>Grade:</label><br>
    <input type="number" step="0.01" name="grade" required><br><br>

    <label>Date:</label><br>
    <input type="date" name="date" required><br><br>

    <label>Note (Optional):</label><br>
    <textarea name="note"></textarea><br><br>

    <button type="submit">Save Activity</button>
</form>
<br>
<a href="{{ route('subjects.show', $subject) }}">Cancel</a>
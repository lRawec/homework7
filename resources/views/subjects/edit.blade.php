<h1>Edit Subject</h1>
<form action="{{ route('subjects.update', $subject) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Subject Name:</label><br>
    <input type="text" name="name" value="{{ $subject->name }}" required><br><br>
    <button type="submit">Update</button>
</form>
<br>
<a href="{{ route('subjects.index') }}">Back</a>
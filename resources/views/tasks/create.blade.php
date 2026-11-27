<x-app-layout>
    <div style="max-width: 700px; margin: 40px auto; padding: 20px;">
        <h1>Create Task</h1>

        @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <p>
                <label>Title</label><br>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </p>

            <p>
                <label>Description</label><br>
                <textarea name="description">{{ old('description') }}</textarea>
            </p>

            <p>
                <label>Status</label><br>
                <select name="status" required>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
            </p>

            <p>
                <label>Priority</label><br>
                <select name="priority" required>
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </p>

            <p>
                <label>Due Date</label><br>
                <input type="date" name="due_date" value="{{ old('due_date') }}">
            </p>

            <button type="submit">Create Task</button>
        </form>
    </div>
</x-app-layout>
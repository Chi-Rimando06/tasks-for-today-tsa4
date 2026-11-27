<x-app-layout>
    <div style="max-width: 700px; margin: 40px auto; padding: 20px;">
        <h1>Edit Task</h1>

        @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')

            <p>
                <label>Title</label><br>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    required>
            </p>

            <p>
                <label>Description</label><br>
                <textarea name="description">{{ old('description', $task->description) }}</textarea>
            </p>

            <p>
                <label>Status</label><br>
                <select name="status" required>
                    <option value="pending" @selected($task->status === 'pending')>
                        Pending
                    </option>

                    <option value="in_progress" @selected($task->status === 'in_progress')>
                        In Progress
                    </option>

                    <option value="done" @selected($task->status === 'done')>
                        Done
                    </option>
                </select>
            </p>

            <p>
                <label>Priority</label><br>
                <select name="priority" required>
                    <option value="low" @selected($task->priority === 'low')>Low</option>
                    <option value="medium" @selected($task->priority === 'medium')>Medium</option>
                    <option value="high" @selected($task->priority === 'high')>High</option>
                </select>
            </p>

            <p>
                <label>Due Date</label><br>
                <input
                    type="date"
                    name="due_date"
                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
            </p>

            <button type="submit">Update Task</button>
        </form>
    </div>
</x-app-layout>
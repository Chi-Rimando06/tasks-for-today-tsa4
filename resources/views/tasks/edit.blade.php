<x-app-layout>
    <div class="tfa-page">
        <h1>Edit Task</h1>

        <div class="tfa-card task-card">
            @if ($errors->any())
            <div class="form-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form
                method="POST"
                action="{{ route('tasks.update', $task) }}"
                class="task-form">
                @csrf
                @method('PUT')

                <label for="title">Title</label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    required>

                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5">{{ old('description', $task->description) }}</textarea>

                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option
                        value="pending"
                        @selected($task->status === 'pending')
                        >
                        Pending
                    </option>

                    <option
                        value="in_progress"
                        @selected($task->status === 'in_progress')
                        >
                        In Progress
                    </option>

                    <option
                        value="done"
                        @selected($task->status === 'done')
                        >
                        Done
                    </option>
                </select>

                <label for="priority">Priority</label>
                <select id="priority" name="priority" required>
                    <option
                        value="low"
                        @selected($task->priority === 'low')
                        >
                        Low
                    </option>

                    <option
                        value="medium"
                        @selected($task->priority === 'medium')
                        >
                        Medium
                    </option>

                    <option
                        value="high"
                        @selected($task->priority === 'high')
                        >
                        High
                    </option>
                </select>

                <label for="due_date">Due Date</label>
                <input
                    id="due_date"
                    type="date"
                    name="due_date"
                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">

                <button class="task-button submit-button" type="submit">
                    Update Task
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
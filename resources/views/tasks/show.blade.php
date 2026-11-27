<x-app-layout>
    <div class="tfa-page">
        <h1>Task Details</h1>

        <div class="tfa-card task-details">
            <h2>{{ $task->title }}</h2>

            <p>
                <strong>Description:</strong>
                {{ $task->description ?? 'No description provided.' }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </p>

            <p>
                <strong>Priority:</strong>
                {{ ucfirst($task->priority) }}
            </p>

            <p>
                <strong>Due Date:</strong>
                {{ $task->due_date?->format('Y-m-d') ?? 'No due date' }}
            </p>

            <p>
                <strong>Archived:</strong>
                {{ $task->is_archived ? 'Yes' : 'No' }}
            </p>

            <div class="detail-actions">
                @auth
                <a
                    class="task-button"
                    href="{{ route('tasks.edit', $task) }}">
                    Edit Task
                </a>
                @endauth

                <a class="task-button" href="{{ route('tasks.index') }}">
                    Back to Tasks
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <div style="max-width: 700px; margin: 40px auto; padding: 20px;">
        <h1>{{ $task->title }}</h1>

        <p><strong>Description:</strong> {{ $task->description ?? 'None' }}</p>
        <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
        <p><strong>Priority:</strong> {{ ucfirst($task->priority) }}</p>
        <p>
            <strong>Due Date:</strong>
            {{ $task->due_date?->format('Y-m-d') ?? 'No date' }}
        </p>

        <a href="{{ route('tasks.index') }}">Back to Tasks</a>
    </div>
</x-app-layout>
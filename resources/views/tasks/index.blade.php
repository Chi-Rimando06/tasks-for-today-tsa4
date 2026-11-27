<x-app-layout>
    <div class="tfa-page">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Tasks</h1>

            @auth
            <a class="task-button" href="{{ route('tasks.create') }}">
                Create Task
            </a>
            @endauth
        </div>

        @if (session('success'))
        <p style="color: green; font-weight: bold;">
            {{ session('success') }}
        </p>
        @endif

        <div class="tfa-card">
            @if ($tasks->isEmpty())
            <p>No active tasks available.</p>
            @else
            <table class="task-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </td>
                        <td>{{ ucfirst($task->priority) }}</td>
                        <td>
                            {{ $task->due_date?->format('Y-m-d') ?? 'No date' }}
                        </td>
                        <td class="task-actions">
                            <div class="action-buttons">
                                <a href="{{ route('tasks.show', $task) }}">
                                    View
                                </a>

                                @auth
                                <a href="{{ route('tasks.edit', $task) }}">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('tasks.destroy', $task) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">
                                        Archive
                                    </button>
                                </form>
                                @endauth
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</x-app-layout>
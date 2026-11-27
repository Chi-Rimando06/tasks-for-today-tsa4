<x-app-layout>
    <div class="tfa-page">
        <h1>Tasks for Today</h1>

        <div class="tfa-card">
            <h2>Welcome to Tasks for Today</h2>

            <p>
                This Laravel application helps users create, update, monitor,
                and archive daily tasks.
            </p>

            <p>
                When a task is marked as done, the system generates an email
                notification using Laravel's mail system.
            </p>

            <a class="task-button" href="{{ route('tasks.index') }}">
                View Tasks
            </a>
        </div>
    </div>
</x-app-layout>
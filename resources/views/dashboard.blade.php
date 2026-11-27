<x-app-layout>
    <div class="tfa-page dashboard-page">

        @if (session('success'))
        <div class="login-success">
            {{ session('success') }}
        </div>
        @endif

        <img
            src="{{ asset('images/hi.gif') }}"
            alt="Welcome animation"
            class="dashboard-gif">

        <div class="dashboard-grid">
            <div class="tfa-card">
                <h2>Task Management</h2>
                <p>This is where you create, update, view, and archive your tasks.</p>

                <a class="task-button" href="{{ route('tasks.index') }}">
                    Open Tasks
                </a>
            </div>

            <div class="tfa-card">
                <h2>Completed Task Notifications</h2>
                <p>
                    An email notification is generated when a task is marked as done.
                </p>

                <a class="task-button" href="{{ route('tasks.create') }}">
                    Create New Task
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
<x-mail::message>
    # Task Completed

    A task has been marked as completed.

    **Task:** {{ $task->title }}

    **Description:** {{ $task->description ?? 'No description provided.' }}

    **Priority:** {{ ucfirst($task->priority) }}

    **Status:** {{ ucfirst($task->status) }}

    Thank you,<br>
    {{ config('app.name') }}
</x-mail::message>
<x-mail::message>
# Task Completed!

A task has been successfully marked as completed.

**Task:** {{ $task->title }}

**Description:** {{ $task->description ?? 'No description provided.' }}

**Status:** {{ ucfirst($task->status) }}

Thank you,

{{ config('app.name') }}
</x-mail::message>
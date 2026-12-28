<x-mail::message>
# A task has been assigned to you

**{{ $task->title }}** has been assigned to you in the project **{{ $task->project->name }}**.

@if ($task->due_date)
Due date: {{ $task->due_date->format('F j, Y') }}
@else
No due date has been set.
@endif

<x-mail::button :url="route('projects.show', $task->project)">
Open project
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

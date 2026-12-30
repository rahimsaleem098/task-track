@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> UPDATES</span>
        <h1 class="page-title">Notifications</h1>
        <p class="page-subtitle">Task assignments and other recent updates.</p>
    </div>
</div>

<section class="management-section">
    @forelse ($notifications as $notification)
        @php
             $event = $notification->data['event'] ?? null;

            $message = $notification->data['message'] ?? match ($event) {
                'task_assigned' => 'A task has been assigned to you.',
                'task_updated' => 'The details of your task have been updated.',
                'task_status_changed' => 'A task status has changed.',
                default => 'Older task notification.',
            };
        @endphp
                <div class="border rounded-3 p-3 mb-3 {{ $notification->read_at ? '' : 'border-success' }}">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <strong>{{ $message }}</strong>
                    <p class="mb-1">
                        {{ $notification->data['task_title'] ?? 'Task' }}
                        —
                        {{ $notification->data['project_name'] ?? 'Project' }}
                    </p>
                    <small class="text-secondary">
                        {{ $notification->created_at->diffForHumans() }}
                    </small>

                    @if (! empty($notification->data['project_id']))
                        <div>
                            <a href="{{ route('projects.show', $notification->data['project_id']) }}">
                                Open project
                            </a>
                        </div>
                    @endif
                </div>

                @if (! $notification->read_at)
                    <form method="POST"
                          action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            Mark as read
                        </button>
                    </form>
                @else
                    <span class="small text-secondary">Read</span>
                @endif
            </div>
        </div>
    @empty
        <p class="text-secondary mb-0">You don’t have any notifications yet.</p>
    @endforelse

    {{ $notifications->links('pagination::bootstrap-5') }}
</section>
@endsection
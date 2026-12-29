<x-mail::message>
# Welcome to TaskTrack, {{ $user->name }}!

Your account is ready. You can now sign in and start organizing your projects and tasks.

<x-mail::button :url="route('dashboard')">
Open your dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

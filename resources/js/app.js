import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});

const userId = document.querySelector('meta[name="user-id"]')?.content;
const toastContainer = document.getElementById('notification-toast-container');

if (userId && window.Echo && toastContainer) {
    window.Echo.private(`App.Models.User.${userId}`)
        .notification((notification) => {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.setAttribute('role', 'status');

            const body = document.createElement('div');
            body.className = 'toast-body';

            const message = document.createElement('strong');
           const eventMessages = {
                task_assigned: 'A task has been assigned to you.',
                task_updated: 'The details of your task have been updated.',
                task_status_changed: 'A task status has changed.',
            };

            message.textContent =
                notification.message
                ?? eventMessages[notification.event]
                ?? 'A TaskTrack update is available.';

            const details = document.createElement('div');
            details.textContent =
                `${notification.task_title} — ${notification.project_name}`;

            const link = document.createElement('a');
            link.className = 'btn btn-sm btn-outline-primary mt-2';
            link.href = `/projects/${encodeURIComponent(notification.project_id)}`;
            link.textContent = 'Open project';

            body.append(message, details, link);
            toast.append(body);
            toastContainer.append(toast);

            const toastInstance = new bootstrap.Toast(toast, { delay: 3500 });
            toastInstance.show();
            const badge = document.getElementById('unread-notification-count');
            if (badge) {
                const newCount = Number(badge.textContent.trim() || 0) + 1;
                badge.textContent = newCount;
                badge.classList.remove('d-none');
            }
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
        });
}
(() => {
    const board = document.getElementById('task-board');

    if (!board) {
        return;
    }

    const modalElement = document.getElementById('task-modal');
    const taskModal = bootstrap.Modal.getOrCreateInstance(modalElement);
    const taskForm = document.getElementById('task-form');
    const taskTitle = document.getElementById('task-modal-title');
    const taskDueDate = document.getElementById('task-due-date');
    const taskAssignee = document.getElementById('task-assigned-to');
    const taskDeadlineLockMessage = document.getElementById('task-deadline-lock-message');
    const submitButton = document.getElementById('task-submit-button');
    const boardMessage = document.getElementById('task-board-message');
    const taskColumns = document.getElementById('task-columns');
    const formMessage = document.getElementById('task-form-message');
    const toast = document.getElementById('task-toast');
    const tasksById = new Map();
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const statusLabels = {
        todo: 'To do',
        in_progress: 'In progress',
        done: 'Done',
    };

    const priorityLabels = {
        low: 'Low',
        medium: 'Medium',
        high: 'High',
    };

    let toastTimer;
    let searchTimer;
    let latestLoad = 0;

    async function requestJson(url, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        };

        if (data !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const responseData = await response.json();

        if (!response.ok) {
            throw { status: response.status, data: responseData };
        }

        return responseData;
    }

    function showBoardMessage(message, isError = false) {
        boardMessage.textContent = message;
        boardMessage.classList.toggle('is-error', isError);
        boardMessage.classList.remove('d-none');
        taskColumns.classList.add('d-none');
    }

    function showToast(message, isError = false) {
        window.clearTimeout(toastTimer);
        toast.textContent = message;
        toast.classList.add('is-visible');
        toast.classList.toggle('is-error', isError);
        toastTimer = window.setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 2800);
    }

    function createStatusSelect(task) {
        const select = document.createElement('select');
        select.className = 'form-select task-status-select';
        select.setAttribute('aria-label', `Change status for ${task.title}`);
        select.dataset.taskId = task.id;
        select.dataset.currentStatus = task.status;

        Object.entries(statusLabels).forEach(([value, label]) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            option.selected = value === task.status;
            select.append(option);
        });

        return select;
    }

    function createTaskCard(task) {
        tasksById.set(task.id, task);

        const card = document.createElement('article');
        card.className = 'task-card';

        const top = document.createElement('div');
        top.className = 'task-card-top';

        const title = document.createElement('h4');
        title.className = 'task-card-title';
        title.textContent = task.title;
        top.append(title);

        const priority = document.createElement('span');
        priority.className = `priority-pill priority-${task.priority}`;
        priority.textContent = priorityLabels[task.priority] ?? task.priority;
        top.append(priority);
        card.append(top);

        if (task.description) {
            const description = document.createElement('p');
            description.className = 'task-card-description';
            description.textContent = task.description;
            card.append(description);
        }

        if (task.assignee) {
            const assignee = document.createElement('p');
            assignee.className = 'task-card-assignee';
            assignee.textContent = `Assigned to ${task.assignee.name}`;
            card.append(assignee);
        }

        const footer = document.createElement('div');
        footer.className = 'task-card-footer';
        const dueDate = document.createElement('span');
        dueDate.className = 'task-due-date';

        if (task.due_date) {
            const parsedDate = new Date(`${task.due_date}T00:00:00`);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const isOverdue = parsedDate < today && task.status !== 'done';
            dueDate.textContent = `${isOverdue ? 'Overdue · ' : 'Due '}${parsedDate.toLocaleDateString(undefined, {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
            })}`;

            if (isOverdue) {
                dueDate.classList.add('is-overdue');
            }
        } else {
            dueDate.textContent = 'No due date';
        }

        footer.append(dueDate);
        if (board.dataset.canUpdateStatus === 'true') {
            footer.append(createStatusSelect(task));
        } else {
            const status = document.createElement('span');
            status.className = 'task-status-readonly';
            status.textContent = statusLabels[task.status] ?? task.status;
            footer.append(status);
        }
        card.append(footer);

        const actions = document.createElement('div');
        actions.className = 'task-card-actions';

        if (board.dataset.canUpdate === 'true') {
            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'task-card-action';
            editButton.dataset.taskAction = 'edit';
            editButton.dataset.taskId = task.id;
            editButton.textContent = 'Edit';
            actions.append(editButton);
        }

        if (board.dataset.canDelete === 'true') {
            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'task-card-action task-card-action-delete';
            deleteButton.dataset.taskAction = 'delete';
            deleteButton.dataset.taskId = task.id;
            deleteButton.textContent = 'Delete';
            actions.append(deleteButton);
        }

        if (actions.children.length > 0) {
            card.append(actions);
        }

        return card;
    }

    function renderTasks(tasks) {
        tasksById.clear();

        document.querySelectorAll('[data-task-list]').forEach((list) => {
            list.replaceChildren();
        });

        const counts = { todo: 0, in_progress: 0, done: 0 };

        tasks.forEach((task) => {
            const list = document.querySelector(`[data-task-list="${task.status}"]`);

            if (!list) {
                return;
            }

            counts[task.status]++;
            list.append(createTaskCard(task));
        });

        Object.entries(counts).forEach(([status, count]) => {
            document.querySelector(`[data-status-count="${status}"]`).textContent = count;
            const list = document.querySelector(`[data-task-list="${status}"]`);

            if (list.children.length === 0) {
                const emptyMessage = document.createElement('p');
                emptyMessage.className = 'task-empty-column';
                emptyMessage.textContent = 'No matching tasks here.';
                list.append(emptyMessage);
            }
        });

        boardMessage.classList.add('d-none');
        taskColumns.classList.remove('d-none');
    }

    async function loadTasks() {
        const currentLoad = ++latestLoad;
        const query = new URLSearchParams();
        const search = document.getElementById('task-search').value.trim();
        const status = document.getElementById('task-filter-status').value;
        const priority = document.getElementById('task-filter-priority').value;

        if (search) {
            query.set('search', search);
        }

        if (status) {
            query.set('status', status);
        }

        if (priority) {
            query.set('priority', priority);
        }

        const queryString = query.toString();
        const url = queryString ? `${board.dataset.listUrl}?${queryString}` : board.dataset.listUrl;

        try {
            const response = await requestJson(url);

            if (currentLoad !== latestLoad) {
                return;
            }

            renderTasks(response.data);
        } catch (error) {
            if (currentLoad === latestLoad) {
                showBoardMessage(error.data?.message ?? 'Could not load tasks. Please refresh and try again.', true);
            }
        }
    }

    function resetTaskForm() {
        taskForm.reset();
        taskForm.dataset.taskId = '';
        taskDueDate.disabled = false;
        taskDeadlineLockMessage.classList.add('d-none');
        taskTitle.textContent = 'Add a task';
        submitButton.textContent = 'Save task';
        formMessage.textContent = '';
        formMessage.classList.add('d-none');

        taskForm.querySelectorAll('.is-invalid').forEach((field) => {
            field.classList.remove('is-invalid');
        });

        taskForm.querySelectorAll('[data-error-for]').forEach((message) => {
            message.textContent = '';
        });
    }

    function showValidationErrors(errors) {
        Object.entries(errors).forEach(([fieldName, messages]) => {
            const field = taskForm.elements.namedItem(fieldName);
            const message = taskForm.querySelector(`[data-error-for="${fieldName}"]`);

            if (field) {
                field.classList.add('is-invalid');
            }

            if (message) {
                message.textContent = messages[0];
            }
        });

        formMessage.textContent = 'Please correct the highlighted fields.';
        formMessage.classList.remove('d-none');
    }

    function openEditModal(task) {
        resetTaskForm();
        taskForm.dataset.taskId = task.id;
        taskTitle.textContent = 'Edit task';
        submitButton.textContent = 'Save changes';
        taskForm.elements.namedItem('title').value = task.title;
        taskForm.elements.namedItem('description').value = task.description ?? '';
        taskForm.elements.namedItem('priority').value = task.priority;
        taskForm.elements.namedItem('status').value = task.status;
        taskForm.elements.namedItem('due_date').value = task.due_date ?? '';
        if (taskAssignee) {
            taskAssignee.value = task.assigned_to ?? '';
        }
        taskDueDate.disabled = task.status === 'done';
        taskDeadlineLockMessage.classList.toggle('d-none', task.status !== 'done');
        taskModal.show();
    }

    document.getElementById('add-task-button')?.addEventListener('click', resetTaskForm);

    modalElement.addEventListener('hidden.bs.modal', resetTaskForm);

    taskForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        resetTaskFormErrors();

        const taskId = taskForm.dataset.taskId;
        const formData = new FormData(taskForm);
        const data = Object.fromEntries(formData.entries());
        delete data._token;

        if (taskId && taskDueDate.disabled) {
            data.due_date = tasksById.get(Number(taskId))?.due_date ?? '';
        }

        const url = taskId
            ? board.dataset.updateUrl.replace('TASK_ID', encodeURIComponent(taskId))
            : board.dataset.storeUrl;
        const method = taskId ? 'PUT' : 'POST';

        submitButton.disabled = true;

        try {
            await requestJson(url, method, data);
            taskModal.hide();
            await loadTasks();
            showToast(taskId ? 'Task updated.' : 'Task created.');
        } catch (error) {
            if (error.status === 422 && error.data.errors) {
                showValidationErrors(error.data.errors);
            } else {
                formMessage.textContent = error.data?.message ?? 'Unable to save this task.';
                formMessage.classList.remove('d-none');
            }
        } finally {
            submitButton.disabled = false;
        }
    });

    function resetTaskFormErrors() {
        formMessage.textContent = '';
        formMessage.classList.add('d-none');
        taskForm.querySelectorAll('.is-invalid').forEach((field) => {
            field.classList.remove('is-invalid');
        });
        taskForm.querySelectorAll('[data-error-for]').forEach((message) => {
            message.textContent = '';
        });
    }

    board.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-task-action]');

        if (!button) {
            return;
        }

        const taskId = Number(button.dataset.taskId);
        const task = tasksById.get(taskId);

        if (button.dataset.taskAction === 'edit' && task) {
            openEditModal(task);
            return;
        }

        if (button.dataset.taskAction === 'delete' && task && window.confirm(`Delete "${task.title}"?`)) {
            const url = board.dataset.deleteUrl.replace('TASK_ID', encodeURIComponent(taskId));

            try {
                const response = await requestJson(url, 'DELETE');
                await loadTasks();
                showToast(response.message);
            } catch (error) {
                showToast(error.data?.message ?? 'Unable to delete this task.', true);
            }
        }
    });

    board.addEventListener('change', async (event) => {
        const select = event.target.closest('.task-status-select');

        if (!select) {
            return;
        }

        const taskId = Number(select.dataset.taskId);
        const previousStatus = select.dataset.currentStatus;
        const url = board.dataset.statusUrl.replace('TASK_ID', encodeURIComponent(taskId));
        select.disabled = true;

        try {
            await requestJson(url, 'PATCH', { status: select.value });
            await loadTasks();
            showToast('Task status updated.');
        } catch (error) {
            select.value = previousStatus;
            showToast(error.data?.message ?? 'Unable to update the task status.', true);
        } finally {
            select.disabled = false;
        }
    });

    document.getElementById('task-search').addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(loadTasks, 250);
    });

    document.getElementById('task-filter-status').addEventListener('change', loadTasks);
    document.getElementById('task-filter-priority').addEventListener('change', loadTasks);

    loadTasks();
})();

<div class="mb-3">
    <label for="name" class="form-label">Project name</label>
    <input id="name" name="name" type="text"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $project->name ?? '') }}" required autofocus>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="4"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deadline" class="form-label">Deadline</label>
    <input id="deadline" name="deadline" type="date"
        class="form-control @error('deadline') is-invalid @enderror"
        value="{{ old('deadline', isset($project) && $project->deadline ? $project->deadline->format('Y-m-d') : '') }}">
    @error('deadline')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
        <option value="active" @selected(old('status', $project->status ?? 'active') === 'active')>Active</option>
        <option value="completed" @selected(old('status', $project->status ?? '') === 'completed')>Completed</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ isset($project) ? 'Update project' : 'Save project' }}</button>
    <a href="{{ isset($project) ? route('projects.show', $project) : route('projects.index') }}"
        class="btn btn-outline-secondary">Cancel</a>
</div>

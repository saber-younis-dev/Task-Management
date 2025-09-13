<div class="form-group">
    <label for="title">Title</label>
    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $task->title ?? '') }}" required>
    @error('title')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" rows="4"
              class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $task->description ?? '') }}</textarea>
    @error('description')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
        <option value="Pending" {{ old('status', $task->status ?? '') === 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ old('status', $task->status ?? '') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ old('status', $task->status ?? '') === 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>
    @error('status')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="assigned_to">Assign To</label>
    <select name="assigned_to" id="assigned_to" class="form-control @error('assigned_to') is-invalid @enderror" required>
        <option value="">Select User</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ old('assigned_to', $task->assigned_to ?? '') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
    @error('assigned_to')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
// resources/views/tasks/form.blade.php
<div class="form-group">
    <label for="title">Title</label>
    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $task->title ?? '') }}" required>
    @error('title')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" rows="4"
              class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $task->description ?? '') }}</textarea>
    @error('description')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
        <option value="Pending" {{ old('status', $task->status ?? '') === 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ old('status', $task->status ?? '') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ old('status', $task->status ?? '') === 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>
    @error('status')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="assigned_to">Assign To</label>
    <select name="assigned_to" id="assigned_to" class="form-control @error('assigned_to') is-invalid @enderror" required>
        <option value="">Select User</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ old('assigned_to', $task->assigned_to ?? '') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
    @error('assigned_to')
    <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div>
    <label for="title">Task title</label>
    <input
        id="title"
        name="title"
        type="text"
        maxlength="150"
        value="{{ old('title', $task->title ?? '') }}"
        required
    >
    @error('title')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="task_date">Task date</label>
    <input
        id="task_date"
        name="task_date"
        type="date"
        value="{{ old('task_date', isset($task->task_date) ? $task->task_date->format('Y-m-d') : '') }}"
        required
    >
    @error('task_date')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="status">Status</label>
    <select id="status" name="status" required>
        <option value="pending"
            @selected(old('status', $task->status ?? 'pending') === 'pending')>
            Pending
        </option>
        <option value="done"
            @selected(old('status', $task->status ?? 'pending') === 'done')>
            Done
        </option>
    </select>
    @error('status')
        <p>{{ $message }}</p>
    @enderror
</div>
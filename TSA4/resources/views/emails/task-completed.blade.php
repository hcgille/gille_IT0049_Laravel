<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Completed</title>
</head>
<body>
    <h1>Task marked as done</h1>

    <p>The following task was marked as done:</p>

    <p><strong>{{ $task->title }}</strong></p>
    <p>Task date: {{ $task->task_date->format('F j, Y') }}</p>
</body>
</html>
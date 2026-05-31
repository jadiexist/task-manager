<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="mb-4">Task Management System</h1>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">
        Add Task
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered bg-white">

        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Due Date</th>
                <th>Status</th>
                <th width="300">Actions</th>
            </tr>
        </thead>

        <tbody>

        @foreach($tasks as $task)

            <tr class="
                {{ $task->status == 'Completed' ? 'table-success' : '' }}
                {{ \Carbon\Carbon::parse($task->due_date)->isPast() && $task->status == 'Pending' ? 'table-danger' : '' }}
            ">

                <td>
                    @if($task->status == 'Completed')
                        <s>{{ $task->title }}</s>
                    @else
                        {{ $task->title }}
                    @endif
                </td>

                <td>{{ $task->category->name }}</td>

                <td>{{ $task->due_date }}</td>

                <td>{{ $task->status }}</td>

                <td class="d-flex gap-2">

                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-warning btn-sm">
                            Toggle
                        </button>
                    </form>

                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="btn btn-info btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>
</html>
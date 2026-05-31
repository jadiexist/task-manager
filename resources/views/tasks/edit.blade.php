<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1>Edit Task</h1>

    <form action="{{ route('tasks.update', $task->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>

            <input type="text"
                   name="title"
                   value="{{ $task->title }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>

            <textarea name="description"
                      class="form-control">{{ $task->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>

            <select name="category_id"
                    class="form-control">

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ $task->category_id == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Due Date</label>

            <input type="date"
                   name="due_date"
                   value="{{ $task->due_date }}"
                   class="form-control">
        </div>

        <button class="btn btn-success">
            Update Task
        </button>

    </form>

</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1>Create Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Title</label>

            <input type="text"
                   name="title"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>

            <textarea name="description"
                      class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>

            <select name="category_id"
                    class="form-control">

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Due Date</label>

            <input type="date"
                   name="due_date"
                   class="form-control">
        </div>

        <button class="btn btn-primary">
            Save Task
        </button>

    </form>

</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4">Todo List</h1>

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form Tambah Todo -->
    <form action="{{ route('todos.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-2">
            <input type="text" name="title" class="form-control" placeholder="Judul Todo" required>
        </div>
        <div class="mb-2">
            <textarea name="description" class="form-control" placeholder="Deskripsi (opsional)"></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Tambah Todo</button>
    </form>

    <!-- Daftar Todo -->
    <ul class="list-group">
        @foreach ($todos as $todo)
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                    <form action="{{ route('todos.toggle', $todo->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-link text-decoration-none p-0">
                            @if ($todo->status)
                                <s>{{ $todo->title }}</s>
                            @else
                                {{ $todo->title }}
                            @endif
                        </button>
                    </form>
                    <p class="mb-0 text-muted">{{ $todo->description }}</p>
                </div>
                <form action="{{ route('todos.destroy', $todo->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>

</body>
</html>
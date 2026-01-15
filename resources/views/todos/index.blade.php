<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 text-dark mb-0">
                {{ __('My To-Dos') }}
            </h2>
            <a href="{{ route('todos.create') }}" class="btn btn-primary shadow-sm">
                {{ __('Create New') }}
            </a>
        </div>
    </x-slot>

    <div class="container pb-5">
        <!-- Filters & Sorting -->
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('todos.index') }}" class="row g-3 align-items-center">
                    <div class="col-auto">
                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <div class="col-auto">
                        <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm">
                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Newest First</option>
                            <option value="due_date" {{ request('sort') == 'due_date' ? 'selected' : '' }}>Due Date</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                @if($todos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Title</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Due Date</th>
                                    <th scope="col" class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todos as $todo)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold {{ $todo->status === 'completed' ? 'text-decoration-line-through text-muted' : 'text-dark' }}">
                                                {{ $todo->title }}
                                            </div>
                                            @if($todo->description)
                                                <small class="text-muted d-block text-truncate" style="max-width: 300px;">{{ $todo->description }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($todo->status === 'completed')
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill">Completed</span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill text-dark">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($todo->due_date)
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar-event me-1"></i>{{ $todo->due_date->format('M d, Y') }}
                                                </small>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                                
                                                <form action="{{ route('todos.update', $todo) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $todo->status === 'completed' ? 'pending' : 'completed' }}">
                                                    <button type="submit" class="btn btn-sm {{ $todo->status === 'completed' ? 'btn-warning' : 'btn-success' }}" title="Toggle Status">
                                                        {{ $todo->status === 'completed' ? 'Undo' : 'Done' }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $todos->withQueryString()->links() }}
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <p class="mb-0">No to-dos found. Create one to get started!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
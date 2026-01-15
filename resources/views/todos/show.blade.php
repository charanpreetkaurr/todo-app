<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 text-dark mb-0">
            {{ __('To-Do Details') }}
        </h2>
    </x-slot>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <h3 class="card-title fw-bold mb-0">{{ $todo->title }}</h3>
                            @if($todo->status === 'completed')
                                <span class="badge bg-success rounded-pill">Completed</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                            @endif
                        </div>

                        <div class="mb-4">
                            <h6 class="text-uppercase text-muted small fw-bold mb-2">Description</h6>
                            <p class="card-text text-secondary">{{ $todo->description ?: 'No description provided.' }}
                            </p>
                        </div>

                        <div class="mb-5">
                            <h6 class="text-uppercase text-muted small fw-bold mb-2">Due Date</h6>
                            <p class="card-text text-secondary">
                                @if($todo->due_date)
                                    {{ $todo->due_date->format('F j, Y, g:i a') }}
                                @else
                                    <span class="fst-italic text-muted">No due date</span>
                                @endif
                            </p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-4 border-top">
                            <a href="{{ route('todos.index') }}" class="text-decoration-none text-secondary">
                                &larr; Back to List
                            </a>

                            <div class="btn-group" role="group">
                                <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this to-do?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Delete</button>
                                </form>
                                <a href="{{ route('todos.edit', $todo) }}" class="btn btn-primary">
                                    {{ __('Edit') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
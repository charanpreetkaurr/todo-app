<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use Illuminate\Support\Facades\Gate;

class TodoController extends Controller
{
    public function index()
    {
        $query = Todo::where('user_id', auth()->id());

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('sort') === 'due_date') {
            $query->orderBy('due_date');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $todos = $query->paginate(10);

        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(StoreTodoRequest $request)
    {
        $request->user()->todos()->create($request->validated());

        return redirect()->route('todos.index')->with('success', 'Todo created successfully.');
    }

    public function show(Todo $todo)
    {
        Gate::authorize('view', $todo);
        return view('todos.show', compact('todo'));
    }

    public function edit(Todo $todo)
    {
        Gate::authorize('update', $todo);
        return view('todos.edit', compact('todo'));
    }

    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        Gate::authorize('update', $todo);

        $todo->update($request->validated());

        return redirect()->route('todos.index')->with('success', 'Todo updated successfully.');
    }

    public function destroy(Todo $todo)
    {
        Gate::authorize('delete', $todo);

        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully.');
    }
}

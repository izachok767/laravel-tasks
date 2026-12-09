<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Notifications\NotePublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $query = Task::with('user')->latest();

        if (!auth()->user()->is_admin) {
            $query->where(function ($q) {
                $q->where('status', '!=', 'completed')
                  ->orWhereNull('status');
            });
        }

        $tasks = $query->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        Gate::authorize('create', Task::class);

        $users = User::where('is_admin', false)->orWhereNull('is_admin')->get();

        return view('tasks.create', compact('users'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Task::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
            'admin_id' => auth()->id(),
        ]);

        if ($task->user) {
            $task->user->notify(new NotePublished($task));
        }

        return redirect()->route('tasks.index');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $users = User::where('is_admin', false)->orWhereNull('is_admin')->get();

        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(StoreTaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        $task->update($request->validated());

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index');
    }

    public function myTasks()
    {
        $tasks = Task::where('user_id', auth()->id())->latest()->get();

        return view('tasks.my', compact('tasks'));
    }

    public function take(Task $task)
    {
        if ($task->user_id !== null) {
            return back();
        }

        $task->update([
            'user_id' => auth()->id(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('tasks.my');
    }

    // 3. Користувач натискає "Здати" всередині завдання
    public function complete(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->update([
            'status' => 'completed',
        ]);

        return back();
    }

    public function cancel(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->update([
            'user_id' => null,
            'status' => 'pending',
        ]);

        return back();
    }
}

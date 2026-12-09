<x-layout title="Завдання">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Завдання</h1>
            @if (!auth()->user()->is_admin)
                <div role="tablist" class="tabs tabs-boxed bg-base-100 p-1 w-fit border border-base-300">
                    <a href="{{ route('tasks.my') }}" role="tab" class="tab">
                        Мої завдання
                    </a>
                </div>
            @endif
            @can('create', \App\Models\Task::class)
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                    Нове завдання
                </a>
            @endcan
        </div>

        <div class="space-y-3 w-full">
            @forelse ($tasks as $task)
                <div class="card bg-base-100 shadow-sm border border-base-300 p-4 flex flex-row items-center justify-between gap-4 w-full">
                    <div>
                        <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-lg hover:underline">
                            {{ $task->title }}
                        </a>
                        @if (!empty($task->description))
                            <p class="text-sm text-base-content/70 mt-1">{{ $task->description }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        {{-- Статус завдання --}}
                        @if ($task->status === 'completed')
                            <span class="badge badge-success badge-lg px-4 py-3.5 text-sm font-semibold rounded-full gap-1.5">
                                ✓ Виконано
                            </span>
                        @elseif ($task->user_id)
                            <span class="badge badge-warning badge-lg px-4 py-3.5 text-sm font-semibold rounded-full gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-900/50"></span>
                                У процесі ({{ $task->user?->name }})
                            </span>
                        @else
                            <span class="badge badge-ghost badge-lg px-4 py-3.5 text-sm font-semibold rounded-full">
                                Вільне
                            </span>
                        @endif

                        {{-- Великий зелений "+" для вільних завдань --}}
                        @if (!auth()->user()->is_admin && !$task->user_id && $task->status !== 'completed')
                            <form action="{{ route('tasks.take', $task) }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    style="background-color: #16a34a; color: white; border: none;"
                                    class="btn btn-sm text-lg font-extrabold px-3.5 hover:opacity-90"
                                    title="Взяти завдання в роботу"
                                >
                                    +
                                </button>
                            </form>
                        @endif

                        {{-- Кнопки адміна --}}
                        @can('update', $task)
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline btn-xs">
                                Редагувати
                            </a>
                        @endcan

                        @can('delete', $task)
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-error btn-xs">
                                    Видалити
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="card bg-base-100 shadow-sm p-6 text-base-content/70 w-full">
                    Завдань поки немає.
                </div>
            @endforelse
        </div>
    </div>
</x-layout>

<x-layout title="Мої завдання">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Завдання</h1>
            <div role="tablist" class="tabs tabs-boxed bg-base-100 p-1 w-fit border border-base-300">
                <a href="{{ route('tasks.index') }}" role="tab" class="tab">
                    Усі завдання
                </a>
            </div>
        </div>

        <div class="space-y-3">
            @forelse ($tasks as $task)
                <div class="card bg-base-100 shadow-sm p-4 flex flex-row items-center justify-between gap-4">
                    <div>
                        <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-lg hover:underline">
                            {{ $task->title }}
                        </a>
                        @if (!empty($task->description))
                            <p class="text-sm text-base-content/70 mt-1">{{ $task->description }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        @if ($task->status === 'completed')
                            <span class="badge badge-success badge-lg px-4 py-3.5 text-sm font-semibold rounded-full gap-1.5">
                                ✓ Здано
                            </span>
                        @else
                            <span class="badge badge-warning badge-lg px-4 py-3.5 text-sm font-semibold rounded-full gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-900/50"></span>
                                В роботі
                            </span>

                            {{-- Кнопка Здати --}}
                            <form action="{{ route('tasks.complete', $task) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm px-4 font-semibold">
                                    Здати
                                </button>
                            </form>

                            {{-- Червоний мінус (Відмінити завдання) --}}
                            <form action="{{ route('tasks.cancel', $task) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="btn btn-error btn-sm text-lg font-extrabold px-3"
                                    title="Відмінити завдання"
                                >
                                    −
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card bg-base-100 shadow-sm p-6 text-base-content/70">
                    У вас поки немає взятих завдань. Перейдіть у «Завдання» та натисніть «+».
                </div>
            @endforelse
        </div>
    </div>
</x-layout>

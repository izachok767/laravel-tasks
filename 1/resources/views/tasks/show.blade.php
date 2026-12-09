<x-layout :title="$task->title ?? 'Задача'">
    <div class="max-w-2xl mx-auto card bg-base-100 shadow-sm border border-base-300 p-6 space-y-4">
        <div>
            <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
            
            {{-- Хто з адмінів створив завдання --}}
            <p class="text-xs text-base-content/60 mt-1">
                Створив адмін: 
                <span class="font-semibold text-base-content/80">
                    {{ $task->admin ? $task->admin->name : 'Не вказано' }}
                </span>
            </p>
        </div>

        @if (!empty($task->description))
            <p class="text-base-content/80 whitespace-pre-line">{{ $task->description }}</p>
        @else
            <p class="text-sm text-base-content/50 italic">Опис до цього завдання не додано.</p>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-2 pt-4 border-t border-base-300">
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">
                ← Назад до списку
            </a>

            @if(auth()->check() && auth()->user()->is_admin)
                <div class="flex gap-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline btn-sm">
                        Редагувати
                    </a>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-error btn-sm">
                            Видалити
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-layout>

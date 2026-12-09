<x-layout>
    <div class="max-w-xl mx-auto mt-8 px-4">
        <div class="card bg-base-100 shadow-sm border border-base-300 p-6">
            <h1 class="text-2xl font-bold mb-4">Редагувати завдання</h1>

            <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Назва завдання</span>
                    </label>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $task->title) }}"
                        class="input input-bordered w-full @error('title') input-error @enderror"
                        required
                    >
                    @error('title')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Текст завдання (опис)</span>
                    </label>
                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Напишіть детальний текст завдання..."
                        class="textarea textarea-bordered w-full @error('description') textarea-error @enderror"
                    >{{ old('description', $task->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control w-full space-y-1.5">
                    <label for="user_id" class="label p-0 justify-between">
                        <span class="label-text font-semibold text-base-content">Призначити виконавця</span>
                        <span class="label-text-alt text-base-content/50">Необов'язково</span>
                    </label>

                    <select
                        id="user_id"
                        name="user_id"
                        class="select select-bordered w-full bg-base-100 focus:select-primary transition-colors @error('user_id') select-error @enderror"
                    >
                        <option value="">Для всіх (вільне завдання)</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $task->user_id ?? '') == $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <p class="text-error text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-control w-full space-y-1.5">
                    <label for="status" class="label p-0 justify-between">
                        <span class="label-text font-semibold text-base-content">Статус завдання</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="select select-bordered w-full bg-base-100 focus:select-primary transition-colors @error('status') select-error @enderror"
                    >
                        <option value="pending" @selected(old('status', $task->status ?? 'pending') === 'pending')>Очікує</option>
                        <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>В роботі</option>
                        <option value="completed" @selected(old('status', $task->status) === 'completed')>Виконано</option>
                    </select>

                    @error('status')
                        <p class="text-error text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="btn btn-primary">
                        Зберегти зміни
                    </button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-ghost">
                        Скасувати
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layout>

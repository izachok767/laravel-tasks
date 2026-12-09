<x-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <div class="card bg-base-100 shadow-md p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">Создать задачу</h1>
                <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">Назад</a>
            </div>

           <form action="/tasks" method="POST" class="space-y-4">

                @csrf

                <div class="form-control w-full">
                    <label class="label">
                        <span class="label-text font-medium">Назва</span>
                    </label>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        class="input input-bordered w-full @error('title') input-error @enderror"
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

                <div class="form-control w-full">
                    <label class="label">
                        <span class="label-text font-medium">Статус</span>
                    </label>
                    <select
                        name="status"
                        class="select select-bordered w-full @error('status') select-error @enderror"
                    >
                        <option value="pending" @selected(old('status', 'pending') === 'pending')>Очікує</option>
                        <option value="in_progress" @selected(old('status') === 'in_progress')>В роботі</option>
                        <option value="completed" @selected(old('status') === 'completed')>Виконано</option>
                    </select>
                    @error('status')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control w-full">
                    <label class="label">
                        <span class="label-text font-medium">Дедлайн</span>
                    </label>
                    <input
                        type="date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        class="input input-bordered w-full @error('due_date') input-error @enderror"
                    >
                    @error('due_date')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="submit" class="btn btn-primary">Зберегти</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
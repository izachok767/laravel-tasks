<x-layout title="Admin Panel">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="card bg-base-100 shadow-sm border border-base-300 p-6">
            <h1 class="text-2xl font-bold mb-2">Панель адміністратора</h1>
            <p class="text-base-content/70 mb-4">
                Вітаємо, {{ auth()->user()->name }}. Тут ви можете переглядати користувачів та керувати завданнями.
            </p>
            <div class="flex gap-3">
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                    + Створити нове завдання
                </a>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline btn-sm">
                    Перейти до списку завдань
                </a>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm border border-base-300 p-6">
            <h2 class="text-xl font-bold mb-4">Користувачі системи</h2>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ім'я</th>
                            <th>Email</th>
                            <th>Роль</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td class="font-medium">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->is_admin)
                                        <span class="badge badge-error badge-sm">Адмін</span>
                                    @else
                                        <span class="badge badge-ghost badge-sm">Користувач</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>

<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Перегляд списку доступний усім авторизованим користувачам.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Перегляд конкретної нотатки доступний усім авторизованим користувачам.
     */
    public function view(User $user, Task $task): bool
    {
        return true;
    }

    /**
     * Створювати може тільки адмін.
     */
    public function create(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    /**
     * Редагувати будь-яку нотатку може тільки адмін.
     */
    public function update(User $user, Task $task): bool
    {
        return (bool) $user->is_admin;
    }

    /**
     * Видаляти будь-яку нотатку може тільки адмін.
     */
    public function delete(User $user, Task $task): bool
    {
        return (bool) $user->is_admin;
    }
}

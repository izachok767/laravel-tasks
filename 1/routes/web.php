<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/admin', function () {
        $users = \App\Models\User::all();
        return view('admin.index', compact('users'));
    })->middleware(\App\Http\Middleware\IsAdmin::class)->name('admin.index');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    Route::get('/my-tasks', [TaskController::class, 'myTasks'])->name('tasks.my');
    Route::post('/tasks/{task}/take', [TaskController::class, 'take'])->name('tasks.take');
    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
Route::patch('/tasks/{task}/cancel', [TaskController::class, 'cancel'])->name('tasks.cancel');

});



    // ... тут твої маршрути /tasks/create, edit, update, destro
// Створення, редагування та видалення — лише для адміна
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/admin', function () {
        $users = User::all();
        return view('admin.index', compact('users'));
    })->name('admin.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});

// Перегляд одного завдання (має йти ПІСЛЯ /tasks/create)
Route::middleware('auth')->get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/feedback', function () {
    return view('feedback');
});

Route::post('/feedback', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'message' => 'required|string|max:500',
    ]);

    session([
        'user_name' => $validated['name'],
        'user_message' => $validated['message'],
    ]);

    return redirect('/feedback');
});

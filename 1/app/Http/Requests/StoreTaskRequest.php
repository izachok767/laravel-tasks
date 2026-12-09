<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
{
    return true; // Обов'язково змініть false на true
}
public function rules(): array
{
    return [
        'title' => 'required|string|min:3|max:255',
        'description' => 'nullable|string',
        'user_id' => 'nullable|exists:users,id',
        'status' => 'nullable|in:pending,in_progress,completed',
        'due_date' => 'nullable|date|after_or_equal:today',
    ];
}

public function messages(): array
{
    return [
        'title.required' => 'Вкажіть назву завдання.',
        'title.min' => 'Назва має містити щонайменше 3 символи.',
        'status.in' => 'Обрано некоректний статус завдання.',
        'due_date.after_or_equal' => 'Дата виконання не може бути в минулому.',
    ];
}

}

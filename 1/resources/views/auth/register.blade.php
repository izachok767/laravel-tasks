<x-layout>
    <x-slot:title>Реєстрація</x-slot:title>

    <div class="max-w-md mx-auto">
        <div class="card bg-base-100 shadow-md border border-base-200">
            <div class="card-body space-y-4">
                <h1 class="text-2xl font-bold">Реєстрація</h1>

                @if ($errors->any())
                    <div role="alert" class="alert alert-error">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/register" method="POST" class="space-y-4" novalidate>
                    @csrf

                    <div class="form-control w-full">
                        <label class="label" for="name">
                            <span class="label-text">Ім'я</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="input input-bordered w-full"
                        >
                        @error('name')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label" for="email">
                            <span class="label-text">Email</span>
                        </label>
                        <input
                            id="email"
                            type="text"
                            name="email"
                            value="{{ old('email') }}"
                            class="input input-bordered w-full"
                        >
                        @error('email')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label" for="password">
                            <span class="label-text">Пароль</span>
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="input input-bordered w-full"
                        >
                        @error('password')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label" for="password_confirmation">
                            <span class="label-text">Підтвердження пароля</span>
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="input input-bordered w-full"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        Зареєструватися
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
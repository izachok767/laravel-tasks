<x-layout>
    <x-slot:title>Вхід</x-slot:title>

    <div class="max-w-md mx-auto">
        <div class="card bg-base-100 shadow-md border border-base-200">
            <div class="card-body space-y-4">
                <h1 class="text-2xl font-bold">Вхід</h1>

                @if ($errors->any())
                    <div role="alert" class="alert alert-error">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-4">
                    @csrf

                    <div class="form-control w-full">
                        <label class="label" for="email">
                            <span class="label-text">Email</span>
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="input input-bordered w-full"
                            required
                        >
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
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        Увійти
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
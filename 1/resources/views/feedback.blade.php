<x-layout>
    <x-slot:title>Форма зворотного зв'язку</x-slot:title>

    <div class="max-w-xl mx-auto">
        <div class="card bg-base-100 shadow-md border border-base-200">
            <div class="card-body space-y-4">
                <h1 class="text-2xl font-bold">Залишити повідомлення</h1>

                @if (session('user_message'))
                    <div role="alert" class="alert alert-success">
                        <div>
                            <div class="font-semibold">Останнє повідомлення із сесії:</div>
                            <div>Ім'я: {{ session('user_name') }}</div>
                            <div>Текст: {{ session('user_message') }}</div>
                        </div>
                    </div>
                @endif

                <form action="/feedback" method="POST" class="space-y-4">
                    @csrf

                    <div class="form-control w-full">
                        <label class="label" for="name">
                            <span class="label-text">Ваше ім'я:</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            placeholder="Введіть ім'я"
                            class="input input-bordered w-full"
                            required
                        >
                    </div>

                    <div class="form-control w-full">
                        <label class="label" for="message">
                            <span class="label-text">Повідомлення:</span>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            placeholder="Напишіть ваше повідомлення..."
                            class="textarea textarea-bordered w-full"
                            required
                        ></textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn btn-primary">Надіслати</button>
                        <button type="button" class="btn btn-outline" onclick="help_modal.showModal()">
                            Підказка
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <dialog id="help_modal" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Перевірка модального вікна</h3>
            <p class="py-4">А я що, а я не знаю, що тобі сказати)</p>
            <div class="modal-action">
                <form method="dialog">
                    <button class="btn">Закрити</button>
                </form>
            </div>
        </div>
    </dialog>
</x-layout>
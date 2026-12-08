<x-layout>
    <x-slot:title>Про нас</x-slot:title>

    <div class="max-w-2xl mx-auto">
        <div class="card bg-base-100 shadow-md border border-base-200">
            <div class="card-body space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-2xl font-bold">Сторінка «Про нас»</h1>
                    <span class="badge badge-primary badge-outline">Blade + daisyUI</span>
                </div>

                <div class="card-actions justify-end pt-2">
                    <a href="/" class="btn btn-ghost">На головну</a>
                    <a href="/feedback" class="btn btn-primary">Зворотний зв'язок</a>
                </div>
            </div>
        </div>
    </div>
</x-layout>><!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>

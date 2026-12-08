<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { home } from '@/routes';
</script>

<template>
    <Head title="About" />

    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#FDFDFC] p-6 text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]"
    >
        <main class="w-full max-w-2xl space-y-4">
            <h1 class="text-3xl font-medium">About</h1>
            <p class="text-[#706f6c] dark:text-[#A1A09A]">
                This is the About page for the application.
            </p>
            <Link
                :href="home()"
                class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
            >
                Back home
            </Link>
        </main>
    </div>
</template>

<script setup lang="ts">
import PublicLayout from './PublicLayout.vue';
</script>

<template>
    <PublicLayout>
        <template #header>
            <h1 class="text-3xl font-bold">Welcome to the Municipality of Camarines Sur</h1>
        </template>
        <section class="mx-auto max-w-3xl p-8 text-center">
            <h2 class="mb-4 text-xl font-semibold">Your Gateway to Local Government Services</h2>
            <p class="mb-6 text-gray-700">Explore news, events, officials, departments, downloads, bids, transparency, and more.</p>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <a href="/about" class="block rounded-lg bg-blue-50 p-6 shadow hover:bg-blue-100">
                    <h3 class="mb-2 text-lg font-bold">About</h3>
                    <p>Learn about our municipality, history, and vision.</p>
                </a>
                <a href="/news" class="block rounded-lg bg-blue-50 p-6 shadow hover:bg-blue-100">
                    <h3 class="mb-2 text-lg font-bold">News</h3>
                    <p>Stay updated with the latest news and announcements.</p>
                </a>
                <a href="/officials" class="block rounded-lg bg-blue-50 p-6 shadow hover:bg-blue-100">
                    <h3 class="mb-2 text-lg font-bold">Officials</h3>
                    <p>Meet your local government officials and leaders.</p>
                </a>
                <a href="/departments" class="block rounded-lg bg-blue-50 p-6 shadow hover:bg-blue-100">
                    <h3 class="mb-2 text-lg font-bold">Departments</h3>
                    <p>Find information about municipal departments and services.</p>
                </a>
            </div>
        </section>
    </PublicLayout>
</template>

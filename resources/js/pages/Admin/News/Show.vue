<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

const { news } = usePage().props as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">View News</h1>
                <Link href="/admin/news" class="text-blue-600 hover:underline">Back to News</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-2xl rounded bg-white p-8 shadow">
            <h2 class="mb-2 text-2xl font-bold">{{ news.title }}</h2>
            <div class="mb-4 text-sm text-gray-500">
                <span
                    >Status: <span class="font-semibold">{{ news.status }}</span></span
                >
                <span v-if="news.published_at"> | Published: {{ new Date(news.published_at).toLocaleString() }}</span>
            </div>
            <div v-if="news.image" class="mb-4">
                <img :src="news.image" :alt="news.title" class="max-h-64 rounded" />
            </div>
            <div v-if="news.excerpt" class="mb-4 text-gray-700 italic">{{ news.excerpt }}</div>
            <div class="prose mb-4 max-w-none" v-html="news.body"></div>
            <div class="mt-8 text-xs text-gray-400">
                Created: {{ new Date(news.created_at).toLocaleString() }}<br />
                Last updated: {{ new Date(news.updated_at).toLocaleString() }}
            </div>
        </div>
    </AppLayout>
</template>

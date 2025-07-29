<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const page = usePage().props.page as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Page Details</h1>
                <Link href="/admin/pages" class="text-blue-600 hover:underline">Back to Pages</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Title:</span> {{ page.title }}</div>
            <div class="mb-4"><span class="font-semibold">Slug:</span> {{ page.slug }}</div>
            <div class="mb-4">
                <span class="font-semibold">Body:</span>
                <div class="prose" v-html="page.body"></div>
            </div>
            <div class="mb-4">
                <span class="font-semibold">Published At:</span> {{ page.published_at ? new Date(page.published_at).toLocaleString() : '-' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ page.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(page.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(page.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/pages/${page.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

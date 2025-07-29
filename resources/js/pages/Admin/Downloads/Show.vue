<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const download = usePage().props.download as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Download Details</h1>
                <Link href="/admin/downloads" class="text-blue-600 hover:underline">Back to Downloads</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Title:</span> {{ download.title }}</div>
            <div class="mb-4"><span class="font-semibold">Slug:</span> {{ download.slug }}</div>
            <div class="mb-4"><span class="font-semibold">Description:</span> {{ download.description }}</div>
            <div class="mb-4">
                <span class="font-semibold">File:</span>
                <a v-if="download.file" :href="download.file" target="_blank" class="text-blue-600 underline">Download File</a>
            </div>
            <div class="mb-4">
                <span class="font-semibold">Published At:</span> {{ download.published_at ? new Date(download.published_at).toLocaleString() : '-' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ download.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(download.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(download.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/downloads/${download.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

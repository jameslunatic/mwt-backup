<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const doc = usePage().props.transparencyDoc as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Transparency Document Details</h1>
                <Link href="/admin/transparencydocs" class="text-blue-600 hover:underline">Back to Transparency Docs</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Title:</span> {{ doc.title }}</div>
            <div class="mb-4"><span class="font-semibold">Slug:</span> {{ doc.slug }}</div>
            <div class="mb-4"><span class="font-semibold">Description:</span> {{ doc.description }}</div>
            <div class="mb-4">
                <span class="font-semibold">File:</span>
                <a v-if="doc.file" :href="doc.file" target="_blank" class="text-blue-600 underline">Download File</a>
            </div>
            <div class="mb-4">
                <span class="font-semibold">Published At:</span> {{ doc.published_at ? new Date(doc.published_at).toLocaleString() : '-' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ doc.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(doc.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(doc.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/transparencydocs/${doc.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

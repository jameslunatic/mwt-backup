<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const item = usePage().props.item as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Gallery Image Details</h1>
                <Link href="/admin/gallery" class="text-blue-600 hover:underline">Back to Gallery</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Title:</span> {{ item.title }}</div>
            <div class="mb-4"><span class="font-semibold">Slug:</span> {{ item.slug }}</div>
            <div class="mb-4"><span class="font-semibold">Description:</span> {{ item.description }}</div>
            <div class="mb-4">
                <span class="font-semibold">Image:</span>
                <img v-if="item.image" :src="item.image" alt="Gallery Image" class="mt-2 h-32 rounded" />
            </div>
            <div class="mb-4">
                <span class="font-semibold">Published At:</span> {{ item.published_at ? new Date(item.published_at).toLocaleString() : '-' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ item.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(item.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(item.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/gallery/${item.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

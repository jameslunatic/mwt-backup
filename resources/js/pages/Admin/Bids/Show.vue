<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const bid = usePage().props.bid as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Bid Details</h1>
                <Link href="/admin/bids" class="text-blue-600 hover:underline">Back to Bids</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Title:</span> {{ bid.title }}</div>
            <div class="mb-4"><span class="font-semibold">Slug:</span> {{ bid.slug }}</div>
            <div class="mb-4"><span class="font-semibold">Description:</span> {{ bid.description }}</div>
            <div class="mb-4">
                <span class="font-semibold">File:</span>
                <a v-if="bid.file" :href="bid.file" target="_blank" class="text-blue-600 underline">Download File</a>
            </div>
            <div class="mb-4">
                <span class="font-semibold">Published At:</span> {{ bid.published_at ? new Date(bid.published_at).toLocaleString() : '-' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ bid.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(bid.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(bid.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/bids/${bid.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const bid = usePage().props.bid as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Bid Details</h1>
                <Link href="/admin/bids" class="text-blue-600 hover:underline dark:text-blue-400 dark:hover:text-blue-300">Back to Bids</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded-lg border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800/50 dark:backdrop-blur-sm">
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Title:</span> 
                <span class="text-gray-900 dark:text-white">{{ bid.title }}</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Slug:</span> 
                <span class="text-gray-900 dark:text-white">{{ bid.slug }}</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Description:</span> 
                <p class="mt-1 text-gray-600 dark:text-gray-300">{{ bid.description }}</p>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">File:</span>
                <a v-if="bid.file" :href="bid.file" target="_blank" class="text-blue-600 underline dark:text-blue-400">Download File</a>
                <span v-else class="text-gray-500 dark:text-gray-400">-</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Published At:</span> 
                <span class="text-gray-900 dark:text-white">{{ bid.published_at ? new Date(bid.published_at).toLocaleString() : '-' }}</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Status:</span> 
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                      :class="{
                          'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': bid.status === 'published',
                          'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300': bid.status === 'draft',
                          'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300': bid.status === 'archived'
                      }">
                    {{ bid.status }}
                </span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Created At:</span> 
                <span class="text-gray-900 dark:text-white">{{ new Date(bid.created_at).toLocaleString() }}</span>
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Updated At:</span> 
                <span class="text-gray-900 dark:text-white">{{ new Date(bid.updated_at).toLocaleString() }}</span>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/bids/${bid.id}/edit`" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

const media = usePage().props.media as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Media</h1>
                <Link href="/admin/media/upload" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Upload Media</Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white dark:bg-gray-800 shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2 dark:border-gray-700">Filename</th>
                        <th class="border px-4 py-2 dark:border-gray-700">Type</th>
                        <th class="border px-4 py-2 dark:border-gray-700">Size</th>
                        <th class="border px-4 py-2 dark:border-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="mediaItem in media.data" :key="mediaItem.id">
                        <td class="border px-4 py-2 dark:border-gray-700 dark:text-gray-100">{{ mediaItem.filename }}</td>
                        <td class="border px-4 py-2 dark:border-gray-700 dark:text-gray-100">{{ mediaItem.type }}</td>
                        <td class="border px-4 py-2 dark:border-gray-700 dark:text-gray-100">{{ mediaItem.size }}</td>
                        <td class="border px-4 py-2 dark:border-gray-700">
                            <Link :href="`/admin/media/${mediaItem.id}/edit`" class="mr-2 text-blue-600 dark:text-blue-400 hover:underline">Edit</Link>
                            <Link :href="`/admin/media/${mediaItem.id}`" class="mr-2 text-green-600 dark:text-green-400 hover:underline">View</Link>
                            <form :action="`/admin/media/${mediaItem.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 dark:text-red-400 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/media/${mediaItem.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="media.links" class="mt-4 flex gap-2">
                <Link
                    v-for="link in media.links"
                    :key="link.url"
                    :href="link.url || '#'"
                    :class="['px-2', { 'font-bold underline': link.active }]"
                >
                    {{ link.label.replace(/<[^>]+>/g, '') }}
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

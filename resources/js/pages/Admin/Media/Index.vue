<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const media = usePage().props.media as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Media Manager</h1>
                <Link href="/admin/media/upload" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Upload Media</Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2 text-gray-600">Preview</th>
                        <th class="border px-4 py-2 text-gray-600">Title</th>
                        <th class="border px-4 py-2 text-gray-600">Type</th>
                        <th class="border px-4 py-2 text-gray-600">Uploaded By</th>
                        <th class="border px-4 py-2 text-gray-600">Uploaded At</th>
                        <th class="border px-4 py-2 text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in media.data" :key="item.id">
                        <td class="border px-4 py-2">
                            <img v-if="item.type === 'image'" :src="item.file" alt="preview" class="h-12 w-12 rounded object-cover" />
                            <span v-else class="text-xs">{{ item.type }}</span>
                        </td>
                        <td class="border px-4 py-2 text-gray-600">{{ item.title }}</td>
                        <td class="border px-4 py-2 text-gray-600">{{ item.type }}</td>
                        <td class="border px-4 py-2 text-gray-600">{{ item.uploaded_by_name }}</td>
                        <td class="border px-4 py-2 text-gray-600">{{ item.uploaded_at ? new Date(item.uploaded_at).toLocaleString() : '-' }}</td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/media/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <form :action="`/admin/media/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/media/${item.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="media.links" class="mt-4 flex gap-2">
                <Link v-for="link in media.links" :key="link.url" :href="link.url || '#'" :class="['px-2', { 'font-bold underline': link.active }]">
                    {{ link.label.replace(/<[^>]+>/g, '') }}
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

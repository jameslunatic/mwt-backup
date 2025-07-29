<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const downloads = usePage().props.downloads as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Downloads</h1>
                <Link href="/admin/downloads/create" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Add Download</Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Published</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in downloads.data" :key="item.id">
                        <td class="border px-4 py-2">{{ item.title }}</td>
                        <td class="border px-4 py-2">{{ item.status }}</td>
                        <td class="border px-4 py-2">{{ item.published_at ? new Date(item.published_at).toLocaleDateString() : '-' }}</td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/downloads/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/downloads/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/downloads/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/downloads/${item.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="downloads.links" class="mt-4 flex gap-2">
                <Link
                    v-for="link in downloads.links"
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

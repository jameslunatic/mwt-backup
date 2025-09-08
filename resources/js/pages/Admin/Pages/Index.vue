<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const pages = usePage().props.pages as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Pages</h1>
                <Link href="/admin/pages/create" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Add Page</Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2 text-gray-700">Title</th>
                        <th class="border px-4 py-2 text-gray-700">Slug</th>
                        <th class="border px-4 py-2 text-gray-700">Status</th>
                        <th class="border px-4 py-2 text-gray-700">Published</th>
                        <th class="border px-4 py-2 text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in pages.data" :key="item.id">
                        <td class="border px-4 py-2 text-gray-700">{{ item.title }}</td>
                        <td class="border px-4 py-2 text-gray-700">{{ item.slug }}</td>
                        <td class="border px-4 py-2 text-gray-700">{{ item.status }}</td>
                        <td class="border px-4 py-2 text-gray-700">
                            {{ item.published_at ? new Date(item.published_at).toLocaleDateString() : '-' }}
                        </td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/pages/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/pages/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/pages/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/pages/${item.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="pages.links" class="mt-4 flex gap-2">
                <Link v-for="link in pages.links" :key="link.url" :href="link.url || '#'" :class="['px-2', { 'font-bold underline': link.active }]">
                    {{ link.label.replace(/<[^>]+>/g, '') }}
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

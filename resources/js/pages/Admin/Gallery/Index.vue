<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
const galleries = usePage().props.galleries as any;
</script>

<template>
    <AppLayout>
        <PageHeader
            :breadcrumbs="[{ label: 'Dashboard', href: '/admin' }, { label: 'Gallery' }]"
            title="Gallery"
            subtitle="View and manage gallery entries"
            class="hadow-lg rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 text-white"
        >
            <template #actions>
                <Link
                    href="/admin/gallery/create"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="mr-2 -ml-1 h-4 w-4" />
                    Add Entry
                </Link>
            </template>
        </PageHeader>

        <!--<template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Gallery</h1>
                <Link href="/admin/gallery/create" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Create Gallery</Link>
            </div>
        </template>-->
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2 text-gray-700">Title</th>
                        <th class="border px-4 py-2 text-gray-700">Description</th>
                        <th class="border px-4 py-2 text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in galleries.data" :key="item.id">
                        <td class="border px-4 py-2 text-gray-700">{{ item.title }}</td>
                        <td class="border px-4 py-2 text-gray-700">{{ item.description }}</td>
                        <td class="border px-4 py-2 text-gray-700">
                            <Link :href="`/admin/gallery/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/gallery/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/gallery/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/gallery/${item.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="galleries.links" class="mt-4 flex gap-2">
                <Link
                    v-for="link in galleries.links"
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

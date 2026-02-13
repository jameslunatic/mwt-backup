<script setup lang="ts">
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';

const pages = usePage().props.pages as any;

const deletePage = (id: number) => {
    if (confirm('Are you sure you want to delete this page?')) {
        router.delete(`/admin/pages/${id}`);
    }
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Pages', href: '/admin/pages' },
        ]"
    >
        <!-- Header card -->
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">National Government Agency Pages</h1>
                <p class="text-white">Manage all NGA pages and details</p>
            </div>
            <Link
                href="/admin/pages/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Page
            </Link>
        </div>

        <!-- Table -->
        <div class="mt-1 overflow-x-auto py-5">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Title</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Slug</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Published</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    <tr v-for="page in pages.data" :key="page.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ page.title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ page.slug }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex rounded-full px-2 text-xs leading-5 font-semibold',
                                                    page.status === 'published'
                                                        ? 'bg-green-100 text-green-800'
                                                        : page.status === 'draft'
                                                          ? 'bg-yellow-100 text-yellow-800'
                                                          : page.status === 'archived'
                                                            ? 'bg-gray-100 text-gray-800'
                                                            : 'bg-red-100 text-red-800',
                                                ]"
                                            >
                                                {{ page.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ page.published_at ? new Date(page.published_at).toLocaleDateString() : '-' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                            <Link :href="`/admin/pages/${page.id}/edit`" class="mr-3 text-indigo-600 hover:text-indigo-900"
                                                >Edit</Link
                                            >
                                            <Link :href="`/admin/pages/${page.id}`" class="mr-3 text-green-600 hover:text-green-900">View</Link>
                                            <button @click="deletePage(page.id)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4" v-if="pages.links">
                            <Pagination :links="pages" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Eye, Pencil, Trash2, Plus, Search, Filter, Calendar, Clock, TrendingUp, FileText } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const news = usePage().props.news as any;
const search = ref('');
const statusFilter = ref('all');
const sortBy = ref('latest');
const showDeleteModal = ref(false);
const newsToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'News', href: '#' },
];

const filteredNews = computed(() => {
    if (!search.value) return news.data;
    return news.data.filter((item: any) => item.title.toLowerCase().includes(search.value.toLowerCase()));
});

function cleanLabel(label: string) {
    // Replace &laquo; and &raquo; with text, strip other HTML
    return label
        .replace(/&laquo;|«/g, 'Previous')
        .replace(/&raquo;|»/g, 'Next')
        .replace(/<[^>]+>/g, '')
        .trim();
    return text;
}

function getStatusColor(status: string) {
    switch (status) {
        case 'published': return 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700';
        case 'draft': return 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700';
        case 'archived': return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
        default: return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
    }
}

function formatDate(dateString: string) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

const confirmDelete = (newsItem: any) => {
    newsToDelete.value = newsItem;
    showDeleteModal.value = true;
};

const deleteNews = () => {
    if (newsToDelete.value) {
        router.delete(`/admin/news/${newsToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                newsToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                newsToDelete.value = null;
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    newsToDelete.value = null;
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-2">
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">News</h1>
                <Link
                    href="/admin/news/create"
                    class="rounded-lg border border-blue-600 bg-blue-600 px-4 py-2 text-white transition hover:bg-blue-700 dark:border-blue-500 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >Add News</Link
                >
            </div>
        </template>
        <div class="mx-auto mt-6 w-full max-w-6xl rounded-xl bg-white p-6 shadow dark:bg-gray-900">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="text-lg font-medium text-gray-700 dark:text-gray-200">News List</div>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search news..."
                    class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none md:w-64 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"
                />
            </div>
            <template v-if="filteredNews.length === 0">
                <div class="flex flex-col items-center justify-center py-16">
                    <svg width="80" height="80" fill="none" viewBox="0 0 80 80" class="mb-4 text-blue-400 dark:text-blue-500">
                        <rect width="80" height="80" rx="16" fill="currentColor" fill-opacity="0.1" />
                        <path
                            d="M40 28a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12zm0 4c-7.732 0-14 3.134-14 7v3h28v-3c0-3.866-6.268-7-14-7zm-12 8c.001-2.21 5.373-5 12-5s11.999 2.79 12 5H28z"
                            fill="currentColor"
                        />
                    </svg>
                    <div class="mb-2 text-xl font-semibold text-gray-600 dark:text-gray-300">No news added</div>
                    <div class="mb-4 text-gray-500 dark:text-gray-400">You have not added any news yet. Click below to add your first news item.</div>
                    <Link
                        href="/admin/news/create"
                        class="rounded-lg border border-blue-600 bg-blue-600 px-6 py-2 text-white transition hover:bg-blue-700 dark:border-blue-500 dark:bg-blue-500 dark:hover:bg-blue-600"
                        >Add News</Link
                    >
                </div>
            </template>
            <template v-else>
                <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                    Title
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                    Published
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                            <tr v-for="item in filteredNews" :key="item.id" class="transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-100">{{ item.title }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        :class="[
                                            'inline-block rounded px-2 py-1 text-xs font-semibold',
                                            item.status === 'published'
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                                : item.status === 'draft'
                                                  ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'
                                                  : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200',
                                        ]"
                                    >
                                        {{ item.status.charAt(0).toUpperCase() + item.status.slice(1) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                    {{ item.published_at ? new Date(item.published_at).toLocaleDateString() : '-' }}
                                </td>
                                <td class="flex items-center justify-center gap-2 px-4 py-3">
                                    <Link
                                        :href="`/admin/news/${item.id}/edit`"
                                        class="rounded p-2 transition hover:bg-blue-100 dark:hover:bg-blue-900"
                                        :title="'Edit'"
                                        ><Pencil class="h-5 w-5 text-blue-600 dark:text-blue-400"
                                    /></Link>
                                    <Link
                                        :href="`/admin/news/${item.id}`"
                                        class="rounded p-2 transition hover:bg-green-100 dark:hover:bg-green-900"
                                        :title="'View'"
                                        ><Eye class="h-5 w-5 text-green-600 dark:text-green-400"
                                    /></Link>
                                    <form :action="`/admin/news/${item.id}`" method="post" class="inline">
                                        <input type="hidden" name="_method" value="delete" />
                                        <button
                                            type="submit"
                                            class="rounded p-2 transition hover:bg-red-100 dark:hover:bg-red-900"
                                            :title="'Delete'"
                                            @click.prevent="$inertia.delete(`/admin/news/${item.id}`)"
                                        >
                                            <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="news.links" class="mt-6 flex justify-end gap-2">
                    <Link
                        v-for="link in news.links"
                        :key="link.url"
                        :href="link.url || '#'"
                        :class="[
                            'rounded border px-3 py-1 text-sm',
                            link.active
                                ? 'border-blue-600 bg-blue-600 text-white dark:border-blue-500 dark:bg-blue-500'
                                : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800',
                        ]"
                    >
                        {{ cleanLabel(link.label) }}
                    </Link>
                </div>
            </template>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                        <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete News Article</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Are you sure you want to delete "{{ newsToDelete?.title }}"? This action cannot be undone.
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button
                        @click="cancelDelete"
                        class="flex-1 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="deleteNews"
                        class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

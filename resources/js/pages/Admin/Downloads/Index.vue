<script setup lang="ts">
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, Plus, Trash2, XCircle } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const downloads = usePage().props.downloads as any;
const search = ref('');
const statusFilter = ref('all');
const categoryFilter = ref('all');
const sortBy = ref('latest');

const showDeleteModal = ref(false);
const downloadToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Download Management', href: '#' },
];

// Filter and sort downloads
const filteredDownloads = computed(() => {
    let filtered = downloads.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter(
            (download: any) =>
                download.title.toLowerCase().includes(search.value.toLowerCase()) ||
                download.description?.toLowerCase().includes(search.value.toLowerCase()) ||
                download.category?.toLowerCase().includes(search.value.toLowerCase()),
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((download: any) => download.status === statusFilter.value);
    }

    // Category filter
    if (categoryFilter.value !== 'all') {
        filtered = filtered.filter((download: any) => download.category === categoryFilter.value);
    }

    // Sort
    filtered.sort((a: any, b: any) => {
        if (sortBy.value === 'latest') {
            return new Date(b.created_at).getTime() - new Date(a.created_at).getTime();
        } else if (sortBy.value === 'oldest') {
            return new Date(a.created_at).getTime() - new Date(b.created_at).getTime();
        } else if (sortBy.value === 'title') {
            return a.title.localeCompare(b.title);
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = downloads.data?.length || 0;
    const published = downloads.data?.filter((download: any) => download.status === 'published').length || 0;
    const draft = downloads.data?.filter((download: any) => download.status === 'draft').length || 0;
    const archived = downloads.data?.filter((download: any) => download.status === 'archived').length || 0;

    return { total, published, draft, archived };
});

// Get unique categories
const categories = computed(() => {
    const cats = downloads.data?.map((download: any) => download.category).filter(Boolean) || [];
    return [...new Set(cats)];
});

function getStatusColor(status: string) {
    switch (status?.toLowerCase()) {
        case 'published':
            return 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700';
        case 'draft':
            return 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700';
        case 'archived':
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
    }
}

function getStatusIcon(status: string) {
    switch (status?.toLowerCase()) {
        case 'published':
            return CheckCircle;
        case 'draft':
            return AlertCircle;
        case 'archived':
            return XCircle;
        default:
            return AlertCircle;
    }
}

function formatDate(dateString: string) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

function getFileExtension(filename: string) {
    if (!filename) return '';
    const parts = filename.split('.');
    return parts.length > 1 ? parts[parts.length - 1].toUpperCase() : '';
}

function getFileIcon(filename: string) {
    const ext = getFileExtension(filename).toLowerCase();
    if (['pdf'].includes(ext)) return '📄';
    if (['doc', 'docx'].includes(ext)) return '📝';
    if (['xls', 'xlsx'].includes(ext)) return '📊';
    if (['ppt', 'pptx'].includes(ext)) return '📋';
    if (['zip', 'rar', '7z'].includes(ext)) return '📦';
    if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) return '🖼️';
    return '📁';
}

function cleanLabel(label: string): string {
    const text = label
        .replace(/&laquo;|«/gi, 'Previous')
        .replace(/&raquo;|»/gi, 'Next')
        .replace(/<[^>]*>/g, '')
        .replace(/\b(Previous|Next)\b.*\b\1\b/i, '$1')
        .trim();
    return text;
}

function confirmDelete(download: any) {
    downloadToDelete.value = download;
    showDeleteModal.value = true;
}

function handleDelete() {
    if (downloadToDelete.value) {
        router.delete(`/admin/downloads/${downloadToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                downloadToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                downloadToDelete.value = null;
            },
        });
    }
}

function cancelDelete() {
    showDeleteModal.value = false;
    downloadToDelete.value = null;
}
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Downloads', href: '/admin/downloads' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Download Management</h1>
                <p class="text-white">Oversee and manage all downloads</p>
            </div>
            <Link
                href="/admin/downloads/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Download
            </Link>
        </div>

        <div class="mt-1 overflow-x-auto py-5">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Title</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">File</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Published</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    <tr v-for="item in filteredDownloads" :key="item.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ item.title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <span class="mr-2 text-lg">{{ getFileIcon(item.file) }}</span>
                                                <div class="text-sm text-gray-900">{{ item.file }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex rounded-full px-2 text-xs leading-5 font-semibold',
                                                    item.status === 'published'
                                                        ? 'bg-green-100 text-green-800'
                                                        : item.status === 'draft'
                                                          ? 'bg-yellow-100 text-yellow-800'
                                                          : item.status === 'archived'
                                                            ? 'bg-gray-100 text-gray-800'
                                                            : 'bg-red-100 text-red-800', // fallback if unknown status
                                                ]"
                                            >
                                                {{ item.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ formatDate(item.published_at) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                            <Link :href="`/admin/downloads/${item.id}/edit`" class="mr-3 text-indigo-600 hover:text-indigo-900"
                                                >Edit</Link
                                            >
                                            <Link :href="`/admin/downloads/${item.id}`" class="mr-3 text-green-600 hover:text-green-900">View</Link>
                                            <button @click="confirmDelete(item)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                    <tr v-if="!filteredDownloads.length">
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No downloads found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4" v-if="downloads.links">
                            <Pagination :links="downloads.links" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>

    <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Download</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Are you sure you want to delete "{{ downloadToDelete?.title }}"? This action cannot be undone.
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
                    @click="handleDelete"
                    class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;

    -webkit-box-orient: vertical;
    overflow: hidden;
}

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

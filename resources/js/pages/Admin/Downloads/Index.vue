<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Plus,
    Search,
    Filter,
    Download,
    FileText,
    Edit,
    Eye,
    Trash2,
    Calendar,
    CheckCircle,
    AlertCircle,
    XCircle,
    HardDrive
} from 'lucide-vue-next';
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
        filtered = filtered.filter((download: any) =>
            download.title.toLowerCase().includes(search.value.toLowerCase()) ||
            download.description?.toLowerCase().includes(search.value.toLowerCase()) ||
            download.category?.toLowerCase().includes(search.value.toLowerCase())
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
        day: 'numeric'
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
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Download Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage downloadable files and resources for the public</p>
                </div>
                <Link
                    href="/admin/downloads/create"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-4 w-4" />
                    Add Download
                </Link>
            </div>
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
                                    @click="confirmDelete(item)"
                                    class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900"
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

    <!-- Delete Confirmation Modal -->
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
    display: box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    display: box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    display: box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    box-orient: vertical;
    overflow: hidden;
}
</style>

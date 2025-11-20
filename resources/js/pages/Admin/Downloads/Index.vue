<script setup lang="ts">
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, ExternalLink, Eye, File as FileIcon, Plus, Search, Trash2, X, XCircle } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const downloads = usePage().props.downloads as any;
const search = ref('');
const statusFilter = ref('all');
const categoryFilter = ref('all');
const sortBy = ref('latest');

const showDeleteModal = ref(false);
const downloadToDelete = ref<any>(null);

const showFilePreviewModal = ref(false);
const fileToPreview = ref<FileDisplayItem | null>(null);

interface DownloadFile {
    original_name: string;
    path: string;
    mime_type: string;
    size: number;
}

interface FileDisplayItem {
    id?: number;
    fileName: string;
    mimeType: string;
    size: number;
    url: string;
    isNew: boolean;
}

// Filter and sort downloads
const filteredDownloads = computed(() => {
    let filtered = downloads.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter(
            (download: any) =>
                download.title.toLowerCase().includes(search.value.toLowerCase()) ||
                download.description?.toLowerCase().includes(search.value.toLowerCase()) ||
                //download.category?.toLowerCase().includes(search.value.toLowerCase()),
                download.categories?.some((c: any) => c.name.toLowerCase().includes(search.value.toLowerCase())) ||
                download.tags?.some((t: any) => t.name.toLowerCase().includes(search.value.toLowerCase())),
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((download: any) => download.status === statusFilter.value);
    }

    // Category filter
    if (categoryFilter.value !== 'all') {
        //filtered = filtered.filter((download: any) => download.category === categoryFilter.value);
        filtered = filtered.filter((download: any) => download.categories?.some((c: any) => c.name === categoryFilter.value));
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

function getFileExtension(file: any) {
    if (!file || typeof file !== 'string') return '';
    const parts = file.split('.');
    return parts.length > 1 ? parts[parts.length - 1].toUpperCase() : '';
}

function getFileIcon(file: any) {
    if (!file || typeof file !== 'string') return '📄';

    const ext = getFileExtension(file).toLowerCase();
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

const formatFileSize = (bytes: number): string => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

function getFilePreviewUrl(file: FileDisplayItem): string | null {
    return file.url;
}

function getFileDisplayItem(item: any): FileDisplayItem | null {
    // Check for the file property and path
    if (!item.file || !item.file.path) return null;

    const publicUrl = `/storage/${item.file.path}`;

    return {
        id: item.id,
        fileName: item.file.original_name || 'Attached File',
        mimeType: item.file.mime_type || '', // Assuming these are available from the backend response
        size: item.file.size || 0, // Assuming these are available from the backend response
        url: publicUrl,
        isNew: false,
    };
}

function openFilePreview(file: FileDisplayItem | null) {
    if (!file) return;
    fileToPreview.value = file;
    showFilePreviewModal.value = true;
}

function closeFilePreview() {
    showFilePreviewModal.value = false;
    fileToPreview.value = null;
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
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:border-gray-700 dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <!-- Filters -->
                        <div class="mb-4 flex flex-wrap gap-4">
                            <div class="relative max-w-md flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <Search class="h-5 w-5 text-gray-400" />
                                </div>
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search by title or description..."
                                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-10 leading-5 text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>
                            <select
                                v-model="statusFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">All Statuses</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>
                            <select
                                v-model="categoryFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">All Categories</option>
                                <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                            </select>
                            <select
                                v-model="sortBy"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="latest">Latest</option>
                                <option value="oldest">Oldest</option>
                                <option value="title">Title (A-Z)</option>
                            </select>
                        </div>

                        <div class="overflow-x-auto rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 rounded-lg dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Service Title
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            File
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Published
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr v-for="item in filteredDownloads" :key="item.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ item.title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button
                                                v-if="item.file"
                                                @click="openFilePreview(getFileDisplayItem(item))"
                                                class="group flex items-center text-left transition-colors hover:text-indigo-600 dark:text-gray-200 dark:hover:text-indigo-400"
                                            >
                                                <span class="mr-2 text-lg">{{ getFileIcon(item.file) }}</span>
                                                <div class="line-clamp-1 max-w-xs text-sm font-medium">{{ item.file.original_name }}</div>
                                                <Eye
                                                    class="ml-2 h-4 w-4 flex-shrink-0 text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400"
                                                />
                                            </button>
                                            <div v-else class="text-sm text-gray-500 dark:text-gray-400">No File</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex rounded-full px-2 text-xs leading-5 font-semibold',
                                                    item.status === 'published'
                                                        ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                                        : item.status === 'draft'
                                                          ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400'
                                                          : item.status === 'archived'
                                                            ? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                                                            : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400', // fallback if unknown status
                                                ]"
                                            >
                                                {{ item.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ formatDate(item.published_at) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                            <Link
                                                :href="`/admin/downloads/${item.id}/edit`"
                                                class="mr-3 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                                >Edit</Link
                                            >
                                            <Link
                                                :href="`/admin/downloads/${item.id}`"
                                                class="mr-3 text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300"
                                                >View</Link
                                            >
                                            <button
                                                @click="confirmDelete(item)"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                            >
                                                Delete
                                            </button>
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

    <div v-if="showFilePreviewModal" class="fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-black/80 transition-opacity" @click="closeFilePreview"></div>

        <div class="relative mx-auto flex min-h-full items-center justify-center p-4">
            <div
                class="relative w-full max-w-4xl transform overflow-hidden rounded-lg bg-white shadow-xl transition-all dark:bg-gray-800"
                :class="{ 'h-[90vh]': showFilePreviewModal }"
            >
                <div class="flex items-center justify-between border-b bg-gray-100 p-4 dark:border-gray-700 dark:bg-gray-700">
                    <div>
                        <h3 class="truncate text-lg font-semibold text-gray-900 dark:text-white">Preview: {{ fileToPreview?.fileName || 'File' }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ fileToPreview ? formatFileSize(fileToPreview.size) : '' }}
                        </p>
                    </div>

                    <button
                        type="button"
                        class="rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-500 dark:text-gray-500 dark:hover:bg-gray-600"
                        @click="closeFilePreview"
                    >
                        <X class="h-6 w-6" />
                    </button>
                </div>

                <div class="h-[calc(90vh-65px)] bg-white p-0 dark:bg-gray-800">
                    <div v-if="fileToPreview" class="h-full w-full">
                        <template v-if="fileToPreview.mimeType && fileToPreview.mimeType.startsWith('image/')">
                            <img :src="getFilePreviewUrl(fileToPreview) ?? ''" :alt="fileToPreview.fileName" class="h-full w-full object-contain" />
                        </template>
                        <template v-else-if="fileToPreview.mimeType && fileToPreview.mimeType.startsWith('application/pdf')">
                            <iframe :src="getFilePreviewUrl(fileToPreview) ?? ''" class="h-full w-full" frameborder="0" />
                        </template>
                        <div v-else class="flex h-full flex-col items-center justify-center p-6 text-center">
                            <FileIcon class="h-12 w-12 text-gray-400" />
                            <p class="mt-4 text-lg font-medium text-gray-900 dark:text-white">File type not supported for inline preview.</p>
                            <a
                                :href="getFilePreviewUrl(fileToPreview) ?? ''"
                                target="_blank"
                                class="mt-2 inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800"
                            >
                                Open in new tab <ExternalLink class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

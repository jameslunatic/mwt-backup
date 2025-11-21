<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ExternalLink, Eye, File as FileIcon, FileText, Undo2, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface DownloadFile {
    original_name: string;
    path: string;
    mime_type: string;
    size: number;
}

interface DownloadEntry {
    id: number;
    title: string;
    slug: string;
    description: string;
    excerpt:string;
    file: DownloadFile | null;
    published_at: string | null;
    status: 'draft' | 'published' | 'archived';
    created_at: string;
    updated_at: string;
    categories: { name: string }[];
    tags: { name: string }[];
}

interface FileDisplayItem {
    id?: number;
    fileName: string;
    mimeType: string;
    size: number;
    url: string;
    isNew: boolean;
}

const download = usePage().props.download as DownloadEntry;
const showFilePreviewModal = ref(false);
const fileToPreview = ref<FileDisplayItem | null>(null);

const allDisplayFiles = computed<FileDisplayItem[]>(() => {
    if (download.file) {
        const publicUrl = `/storage/${download.file.path}`;

        return [
            {
                id: download.id,
                fileName: download.file.original_name,
                mimeType: download.file.mime_type,
                size: download.file.size,
                url: publicUrl,
                isNew: false,
            },
        ];
    }
    return [];
});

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

function openFilePreview(file: FileDisplayItem) {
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
            { title: download.title, href: `/admin/downloads/${download.id}` },
        ]"
    >
        <PageHeader :title="download.title" :subtitle="`Details for Item No.: ${download.id}`">
            <template #actions>
                <Link
                    :href="`/admin/downloads/${download.id}/edit`"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    Edit Download
                </Link>
                <Link
                    href="/admin/downloads"
                    class="ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Downloads
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-200">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-4">
                                <h2 class="mb-4 border-b pb-2 text-2xl font-bold text-gray-700 dark:text-white">General Information</h2>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Title</p>
                                    <p class="text-lg">{{ download.title }}</p>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Slug</p>
                                    <p class="text-lg">{{ download.slug }}</p>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Status</p>
                                    <span
                                        :class="{
                                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': download.status === 'published',
                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300': download.status === 'draft',
                                            'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300': download.status === 'archived',
                                        }"
                                        class="inline-flex items-center rounded-full px-3 py-0.5 text-sm font-medium capitalize"
                                    >
                                        {{ download.status }}
                                    </span>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Published At</p>
                                    <p class="text-lg">
                                        {{ download.published_at ? new Date(download.published_at).toLocaleString() : 'Not scheduled' }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <h2 class="mb-3 border-b pb-1 text-2xl font-bold text-gray-700 dark:text-white">Attached File</h2>

                                <div>
                                    <div v-if="allDisplayFiles.length" class="flex flex-wrap gap-2 pt-1">
                                        <div
                                            v-for="(file, index) in allDisplayFiles"
                                            :key="file.id ?? file.fileName + index"
                                            class="flex items-center gap-1 rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700"
                                        >
                                            <div class="flex items-center truncate">
                                                <FileText class="mr-2 h-4 w-4 text-blue-500" />
                                                <span class="truncate font-medium text-gray-700 dark:text-gray-200" :title="file.fileName">{{
                                                    file.fileName
                                                }}</span>
                                                <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">({{ formatFileSize(file.size) }})</span>
                                            </div>
                                            <button
                                                type="button"
                                                @click="openFilePreview(file)"
                                                class="ml-4 flex-shrink-0 text-indigo-600 transition-colors hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"
                                            >
                                                <span class="sr-only">View file: {{ file.fileName }}</span>
                                                <Eye class="h-4 w-4" />
                                            </button>
                                            <a
                                                :href="getFilePreviewUrl(file) ?? '#'"
                                                target="_blank"
                                                title="Download File"
                                                class="ml-1 flex-shrink-0 text-green-600 transition-colors hover:text-green-800 dark:text-green-400 dark:hover:text-green-300"
                                            >
                                                <span class="sr-only">Download file: {{ file.fileName }}</span>
                                                <ExternalLink class="h-4 w-4" />
                                            </a>
                                        </div>
                                    </div>
                                    <p v-else class="pt-2 text-sm text-gray-500 dark:text-gray-400">No file attached.</p>
                                </div>

                                <div class="mt-8 border-t border-gray-200 pt-4 dark:border-gray-700">
                                    <h2 class="mb-4 text-2xl font-bold text-gray-700 dark:text-white">Description</h2>
                                    <p class="text-base whitespace-pre-wrap text-gray-700 dark:text-gray-300">
                                        <p class="font-medium text-gray-500 dark:text-gray-400">Excerpt</p>
                                        <p class="text-lg">{{ download.excerpt }}</p>
                                        <p class="mt-3 font-medium text-gray-500 dark:text-gray-400">Full Description</p>
                                        <p class="text-lg">{{ download.description || 'No description provided.' }}</p>
                                    </p>
                                </div>

                                <!-- <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Categories</p>
                                    <div class="flex flex-wrap gap-2 pt-2">
                                        <span
                                            v-for="category in download.categories"
                                            :key="category.name"
                                            class="inline-flex items-center rounded-full bg-blue-100 px-3 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-300"
                                        >
                                            {{ category.name }}
                                        </span>
                                        <span v-if="download.categories.length === 0" class="text-sm text-gray-500 dark:text-gray-400">None</span>
                                    </div>
                                </div> -->

                                <!-- <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Tags</p>
                                    <div class="flex flex-wrap gap-2 pt-2">
                                        <span
                                            v-for="tag in download.tags"
                                            :key="tag.name"
                                            class="inline-flex items-center rounded-full bg-purple-100 px-3 py-0.5 text-xs font-medium text-purple-800 dark:bg-purple-900 dark:text-purple-300"
                                        >
                                            {{ tag.name }}
                                        </span>
                                        <span v-if="download.tags.length === 0" class="text-sm text-gray-500 dark:text-gray-400">None</span>
                                    </div>
                                </div> -->
                            </div>
                        </div>

                        <div class="mt-8 border-t border-gray-200 pt-4 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
                            <p>Created: {{ new Date(download.created_at).toLocaleString() }}</p>
                            <p>Last Updated: {{ new Date(download.updated_at).toLocaleString() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>

    <div v-if="showFilePreviewModal" class="fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-black/30 backdrop-blur-sm transition-opacity" @click="closeFilePreview"></div>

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
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ExternalLink, File as FileIcon } from 'lucide-vue-next';
import { computed } from 'vue';

import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

interface FileDisplayItem {
    original_name: string;
    mime_type: string;
    size: number;
    path: string;
}

const props = defineProps<{
    download: {
        title: string;
        description: string;
        excerpt: string | null;
        file: FileDisplayItem | null;
    };
    metaTitle: string;
    metaDescription: string;
}>();

const fileToPreview = computed(() => {
    const rawFile = props.download.file;

    if (!rawFile || !rawFile.path) {
        console.log('fileToPreview: No file or file path found.');
        return null;
    }

    const previewUrl = route('public.downloadableforms.file', props.download.slug);
    const downloadUrl = route('public.downloadableforms.download', props.download.slug);

    const processedFile = {
        fileName: rawFile.original_name || 'Attached File',
        mimeType: rawFile.mime_type || '',
        size: rawFile.size || 0,
        previewUrl,
        downloadUrl,
    };
    console.log('Generated file preview URL:', previewUrl);
    console.log('Generated file download URL:', downloadUrl);

    return processedFile;
});

const getFilePreviewUrl = (file: { previewUrl: string }) => {
    return file.previewUrl;
};

// Simple placeholder for file size formatting
const formatFileSize = (bytes: number | undefined) => {
    if (bytes === undefined) return '';
    const i = bytes === 0 ? 0 : Math.floor(Math.log(bytes) / Math.log(1024));
    return (bytes / Math.pow(1024, i)).toFixed(2) + ' ' + ['B', 'KB', 'MB', 'GB', 'TB'][i];
};
</script>

<template>
    <Head :title="props.metaTitle" />
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <div class="mx-auto max-w-6xl px-4 pt-8 pb-8 sm:px-6 lg:px-8">
                            <Link :href="route('public.downloadableforms.index')" class="mb-6 block text-blue-600 hover:underline">
                                ← Back to Downloadable Forms
                            </Link>

                            <h1 class="mb-2 text-4xl font-extrabold text-gray-900">
                                {{ props.download.title }}
                            </h1>

                            <p v-if="props.download.excerpt" class="mb-8 border-b pb-2 text-2xl text-xl text-gray-700 italic">
                                {{ props.download.excerpt }}
                            </p>

                            <div v-if="fileToPreview" class="mt-10 rounded-lg border border-gray-200 shadow-xl">
                                <div class="flex items-center justify-between border-b bg-gray-100 p-4">
                                    <div>
                                        <h3 class="truncate text-lg font-semibold text-gray-900">Preview: {{ fileToPreview.fileName || 'File' }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Size: {{ formatFileSize(fileToPreview.size) }}</p>
                                    </div>

                                    <a
                                        :href="fileToPreview.downloadUrl"
                                        target="_blank"
                                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                                    >
                                        Download File
                                    </a>
                                </div>

                                <div class="h-[90vh] bg-white p-0 dark:bg-gray-800">
                                    <div class="h-full w-full">
                                        <template v-if="fileToPreview.mimeType && fileToPreview.mimeType.startsWith('image/')">
                                            <img
                                                :src="getFilePreviewUrl(fileToPreview)"
                                                :alt="fileToPreview.fileName"
                                                class="h-full w-full object-contain p-4"
                                            />
                                        </template>

                                        <template v-else-if="fileToPreview.mimeType && fileToPreview.mimeType.startsWith('application/pdf')">
                                            <iframe :src="getFilePreviewUrl(fileToPreview)" class="h-full w-full" frameborder="0" />
                                        </template>

                                        <div v-else class="flex h-full flex-col items-center justify-center p-6 text-center">
                                            <FileIcon class="h-12 w-12 text-gray-400" />
                                            <p class="mt-4 text-lg font-medium text-gray-900 dark:text-white">
                                                File type ({{ fileToPreview.mimeType }}) not supported for inline preview.
                                            </p>
                                            <a
                                                :href="fileToPreview.downloadUrl"
                                                target="_blank"
                                                class="mt-4 inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800"
                                            >
                                                Click here to download <ExternalLink class="h-4 w-4" />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-12">
                                <h2 class="mb-4 text-2xl font-bold text-gray-800">Description</h2>
                                <div
                                    class="prose prose-lg dark:prose-invert max-w-none whitespace-pre-wrap text-gray-600"
                                    v-html="props.download.description"
                                ></div>
                            </div>
                            <p v-if="!fileToPreview" class="my-10 text-center text-gray-500 italic">No file available for this download entry.</p>
                        </div>
                    </div>
                </div>

                <RightSideBar />
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>

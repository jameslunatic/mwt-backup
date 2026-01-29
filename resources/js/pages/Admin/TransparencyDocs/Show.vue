<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ExternalLink, Eye, File as FileIcon, FileText, Undo2, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

// Define TransparencyDoc interface
interface TransparencyDocFile {
    original_name: string;
    path: string;
    mime_type: string;
    size: number;
    uploaded_at?: string;
}

interface TransparencyDoc {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    file: TransparencyDocFile | null;
    category: string;
    subcategory: string;
    status: 'draft' | 'published' | 'archived';
    published_at: string;
    created_at: string;
    updated_at: string;
    user?: {
        id: number;
        name: string;
    };
}

interface FileDisplayItem {
    id?: number;
    fileName: string;
    mimeType: string;
    size: number;
    url: string;
    isNew: boolean;
}

const doc = usePage().props.transparencyDoc as TransparencyDoc;
const showFilePreviewModal = ref(false);
const fileToPreview = ref<FileDisplayItem | null>(null);

// Subcategory Map for readable labels
const subcategoryMap: Record<string, { label: string; value: string }[]> = {
    transparency: [
        { label: 'Financial Report', value: 'financialreport' },
        { label: 'Procurement', value: 'procurement' },
        { label: 'Projects', value: 'projects' },
        { label: 'Ordinances', value: 'ordinances' },
        { label: 'Resolutions', value: 'resolutions' },
    ],
    citizencharter: [
        { label: 'Service Standards', value: 'servicestandards' },
        { label: 'Step-by-Step Guide', value: 'stepbystep' },
        { label: 'Forms', value: 'forms' },
        { label: 'Policies', value: 'policies' },
    ],
    registration: [
        { label: 'Business Registration', value: 'businessregistration' },
        { label: 'Requirements', value: 'requirements' },
        { label: 'Fees & Taxes', value: 'feestaxes' },
        { label: 'Procedures', value: 'procedures' },
        { label: 'Renewal', value: 'renewal' },
    ],
    safety: [
        { label: 'Safety Protocols', value: 'safetyprotocols' },
        { label: 'Certification', value: 'certification' },
        { label: 'Inspection', value: 'inspection' },
        { label: 'Training', value: 'training' },
        { label: 'Compliance', value: 'compliance' },
    ],
};

const getSubcategoryLabel = (cat: string, sub: string) => {
    if (!cat || !sub) return sub || '-';
    const map = subcategoryMap[cat];
    if (map) {
        const found = map.find((item) => item.value === sub);
        if (found) return found.label;
    }
    return sub;
};

const getCategoryLabel = (cat: string) => {
    const options = [
        { label: 'Transparency Seal', value: 'transparency' },
        { label: "Citizen's Charter", value: 'citizencharter' },
        { label: 'Certificate of Registration', value: 'registration' },
        { label: 'Safety Seal', value: 'safety' },
    ];
    const found = options.find((c) => c.value === cat);
    return found ? found.label : cat;
};

const allDisplayFiles = computed<FileDisplayItem[]>(() => {
    if (doc.file) {
        const publicUrl = `/storage/${doc.file.path}`;
        return [
            {
                id: doc.id,
                fileName: doc.file.original_name,
                mimeType: doc.file.mime_type,
                size: doc.file.size,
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
            { title: 'Transparency Docs', href: '/admin/transparencydocs' },
            { title: doc.title, href: `/admin/transparencydocs/${doc.id}` },
        ]"
    >
        <PageHeader :title="doc.title" subtitle="Transparency Document Details">
            <template #actions>
                <Link
                    :href="`/admin/transparencydocs/${doc.id}/edit`"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    Edit Document
                </Link>
                <Link
                    href="/admin/transparencydocs"
                    class="ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Docs
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-200">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div class="space-y-4 pt-4">
                                <h2 class="mb-4 border-b pb-2 text-2xl font-bold text-gray-700 dark:text-white">Core Details</h2>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Document Title</p>
                                    <p class="text-lg">{{ doc.title }}</p>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Category</p>
                                    <p class="text-lg">{{ getCategoryLabel(doc.category) }}</p>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Subcategory</p>
                                    <p class="text-lg">{{ getSubcategoryLabel(doc.category, doc.subcategory) }}</p>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Status</p>
                                    <span
                                        :class="{
                                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': doc.status === 'published',
                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300': doc.status === 'draft',
                                            'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300': doc.status === 'archived',
                                        }"
                                        class="mt-1 inline-flex items-center rounded-full px-3 py-0.5 text-sm font-medium capitalize"
                                    >
                                        {{ doc.status }}
                                    </span>
                                </div>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-500 dark:text-gray-400">Published At</p>
                                    <p class="text-lg">
                                        {{ doc.published_at ? new Date(doc.published_at).toLocaleString() : 'Not scheduled' }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-4 md:col-span-2">
                                <div class="border-b border-gray-200 pt-4 pb-8 dark:border-gray-700">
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
                                                    <span class="ml-2 text-xs text-gray-500 dark:text-gray-400"
                                                        >({{ formatFileSize(file.size) }})</span
                                                    >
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
                                </div>
                                <div class="dark:border-gray-700">
                                    <h2 class="mb-4 text-2xl font-bold text-gray-700 dark:text-white">Description</h2>
                                    <div class="text-base whitespace-pre-wrap text-gray-700 dark:text-gray-300">
                                        <p class="text-lg">{{ doc.description || 'No description provided.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 border-t border-gray-200 pt-4 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
                            <p>Created: {{ new Date(doc.created_at).toLocaleString() }}</p>
                            <p>Last Updated: {{ new Date(doc.updated_at).toLocaleString() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="showFilePreviewModal" class="fixed inset-0 z-[100] overflow-y-auto">
            <div class="fixed inset-0 bg-black/30 backdrop-blur-sm transition-opacity" @click="closeFilePreview"></div>

            <div class="relative mx-auto flex min-h-full items-center justify-center p-4">
                <div
                    class="relative w-full max-w-4xl transform overflow-hidden rounded-lg bg-white shadow-xl transition-all dark:bg-gray-800"
                    :class="{ 'h-[90vh]': showFilePreviewModal }"
                >
                    <div class="flex items-center justify-between border-b bg-gray-100 p-4 dark:border-gray-700 dark:bg-gray-700">
                        <div>
                            <h3 class="truncate text-lg font-semibold text-gray-900 dark:text-white">
                                Preview: {{ fileToPreview?.fileName || 'File' }}
                            </h3>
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
                                <img
                                    :src="getFilePreviewUrl(fileToPreview) ?? ''"
                                    :alt="fileToPreview.fileName"
                                    class="h-full w-full object-contain"
                                />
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
    </AppLayout>
</template>

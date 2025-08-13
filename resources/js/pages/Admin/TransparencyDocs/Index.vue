<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Plus,
    Search,
    Filter,
    FileText,
    Eye,
    Download,
    Edit,
    Trash2,
    Calendar,
    CheckCircle,
    AlertCircle,
    XCircle,
    Shield
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

import type { PageProps as InertiaPageProps } from '@inertiajs/core';

type DocumentStatus = 'draft' | 'published' | 'archived' | string;
type SortBy = 'latest' | 'oldest' | 'title' | 'status';

interface TransparencyDoc {
    id: number;
    title: string;
    description?: string;
    file_url?: string;
    file_path?: string;
    file_size?: number;
    mime_type?: string;
    published_at: string;
    status: DocumentStatus;
    category?: string;
    created_at?: string;
    updated_at?: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Pagination<T> {
    data: T[];
    current_page: number;
    first_page_url: string;
    from: number;
    last_page: number;
    last_page_url: string;
    links: PaginationLink[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number;
    total: number;
}

interface PageProps extends InertiaPageProps {
    transparencyDocs: Pagination<TransparencyDoc>;
    [key: string]: unknown; // Allow other props
}

const page = usePage<PageProps>();
const transparencyDocs = computed(() => page.props.transparencyDocs);
const docs = computed(() => transparencyDocs.value?.data || []);

// Reactive references
const search = ref<string>('');
const statusFilter = ref<string>('all');
const categoryFilter = ref<string>('all');
const sortBy = ref<SortBy>('latest');

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Transparency', href: route('admin.transparencydocs.index') },
    { title: 'Documents', href: '#' },
];

// Filter and sort documents
const filteredDocs = computed(() => {
    let filtered = [...docs.value];

    // Search filter
    if (search.value) {
        filtered = filtered.filter((doc: TransparencyDoc) =>
            doc.title.toLowerCase().includes(search.value.toLowerCase()) ||
            doc.description?.toLowerCase().includes(search.value.toLowerCase()) ||
            doc.category?.toLowerCase().includes(search.value.toLowerCase())
        );
    }

    // Status filter
import {
    Plus,
    Search,
    Filter,
    FileText,
    Eye,
    Download,
    Edit,
    Trash2,
    Calendar,
    CheckCircle,
    AlertCircle,
    XCircle,
    Shield
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

import type { PageProps as InertiaPageProps } from '@inertiajs/core';

type DocumentStatus = 'draft' | 'published' | 'archived' | string;
type SortBy = 'latest' | 'oldest' | 'title' | 'status';

interface TransparencyDoc {
    id: number;
    title: string;
    description?: string;
    file_url?: string;
    file_path?: string;
    file_size?: number;
    mime_type?: string;
    published_at: string;
    status: DocumentStatus;
    category?: string;
    created_at?: string;
    updated_at?: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Pagination<T> {
    data: T[];
    current_page: number;
    first_page_url: string;
    from: number;
    last_page: number;
    last_page_url: string;
    links: PaginationLink[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number;
    total: number;
}

interface PageProps extends InertiaPageProps {
    transparencyDocs: Pagination<TransparencyDoc>;
    [key: string]: unknown; // Allow other props
}

const page = usePage<PageProps>();
const transparencyDocs = computed(() => page.props.transparencyDocs);
const docs = computed(() => transparencyDocs.value?.data || []);

// Reactive references
const search = ref<string>('');
const statusFilter = ref<string>('all');
const categoryFilter = ref<string>('all');
const sortBy = ref<SortBy>('latest');

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Transparency', href: route('admin.transparencydocs.index') },
    { title: 'Documents', href: '#' },
];

// Filter and sort documents
const filteredDocs = computed(() => {
    let filtered = [...docs.value];

    // Search filter
    if (search.value) {
        filtered = filtered.filter((doc: TransparencyDoc) =>
            doc.title.toLowerCase().includes(search.value.toLowerCase()) ||
            doc.description?.toLowerCase().includes(search.value.toLowerCase()) ||
            doc.category?.toLowerCase().includes(search.value.toLowerCase())
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((doc: TransparencyDoc) => doc.status === statusFilter.value);
    }

    // Category filter
    if (categoryFilter.value !== 'all') {
        filtered = filtered.filter((doc: TransparencyDoc) => doc.category === categoryFilter.value);
    }

    // Sort with proper null checks for dates
    filtered.sort((a: TransparencyDoc, b: TransparencyDoc) => {
        if (sortBy.value === 'latest') {
            const dateA = new Date(a.published_at || a.created_at || 0).getTime();
            const dateB = new Date(b.published_at || b.created_at || 0).getTime();
            return dateB - dateA;
        } else if (sortBy.value === 'oldest') {
            const dateA = new Date(a.published_at || a.created_at || 0).getTime();
            const dateB = new Date(b.published_at || b.created_at || 0).getTime();
            return dateA - dateB;
        } else if (sortBy.value === 'title') {
            return a.title.localeCompare(b.title);
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = transparencyDocs.value?.data.length || 0;
    const published = transparencyDocs.value?.data.filter((doc: TransparencyDoc) => doc.status === 'published').length || 0;
    const draft = transparencyDocs.value?.data.filter((doc: TransparencyDoc) => doc.status === 'draft').length || 0;
    const archived = transparencyDocs.value?.data.filter((doc: TransparencyDoc) => doc.status === 'archived').length || 0;

    return { total, published, draft, archived };
});

// Get unique categories
const categories = computed(() => {
    const cats = transparencyDocs.value?.data.map((doc: TransparencyDoc) => doc.category).filter(Boolean) || [];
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

function formatDate(dateString?: string) {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        return isNaN(date.getTime())
            ? 'Invalid date'
            : date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            });
    } catch (e) {
        return 'Invalid date';
    }
}

function cleanLabel(label: string): string {
    const text = label
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;')
        .trim();
    return text;
}

function getFileExtension(url: string): string {
    try {
        const urlObj = new URL(url);
        const pathname = urlObj.pathname;
        const filename = pathname.split('/').pop() || '';
        const extension = filename.split('.').pop()?.toLowerCase() || '';
        return extension;
    } catch (e) {
        const parts = url.split('.');
        return parts.length > 1 ? parts.pop()?.toLowerCase() || '' : '';
    }
}

function getFileTypeTag(extension: string): string {
    const docTypes = ['doc', 'docx', 'odt'];
    const pdfTypes = ['pdf'];
    const imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    const sheetTypes = ['xls', 'xlsx', 'csv', 'ods'];

    if (docTypes.includes(extension)) return 'document';
    if (pdfTypes.includes(extension)) return 'pdf';
    if (imageTypes.includes(extension)) return 'image';
    if (sheetTypes.includes(extension)) return 'spreadsheet';
    return 'file';
}

function getFileNameFromUrl(url: string): { name: string, type: string, extension: string } {
    try {
        const urlObj = new URL(url);
        const pathname = urlObj.pathname;
        const fullName = pathname.split('/').pop() || url;
        const extension = getFileExtension(url);
        const name = fullName.replace(`.${extension}`, '');
        const type = getFileTypeTag(extension);

        return { name, type, extension };
    } catch (e) {
        const fullName = url.split('/').pop() || url;
        const extension = getFileExtension(url);
        const name = fullName.replace(`.${extension}`, '');
        const type = getFileTypeTag(extension);

        return { name, type, extension };
    }
}

function isValidUrl(url: string): boolean {
    try {
        new URL(url);
        return true;
    } catch (e) {
        return false;
    }
}

// Methods
const confirmDelete = (doc: TransparencyDoc) => {
    if (confirm(`Are you sure you want to delete "${doc.title}"? This action cannot be undone.`)) {
        // Use Inertia's router for the delete request
        const url = `/admin/transparency/${doc.id}`;
        const options = {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        };

        fetch(url, options)
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                } else if (response.ok) {
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error deleting document:', error);
                alert('An error occurred while deleting the document. Please try again.');
            });
    }
};
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
</script>

<template>
    <AppLayout>
        <template #header>
<<<<<<< HEAD
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Transparency Docs</h1>
                <Link href="/admin/transparencydocs/create" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Add Document</Link>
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
                    <tr v-for="item in docs.data" :key="item.id">
                        <td class="border px-4 py-2">{{ item.title }}</td>
                        <td class="border px-4 py-2">{{ item.status }}</td>
                        <td class="border px-4 py-2">{{ item.published_at ? new Date(item.published_at).toLocaleDateString() : '-' }}</td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/transparencydocs/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/transparencydocs/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/transparencydocs/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/transparencydocs/${item.id}`)"
=======
            <!-- Page header with title and action button -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-4">
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white leading-tight">Transparency Documents</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage all transparency documents and public records</p>
                </div>
                <div class="flex-shrink-0">
                    <Link
                        :href="route('admin.transparencydocs.create')"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-600 transition-colors duration-200"
                        aria-label="Add new transparency document"
                    >
                        <Plus class="w-4 h-4 mr-2" aria-hidden="true" />
                        <span>Add Document</span>
                    </Link>
                </div>
            </div>
        </template>

        <!-- Statistics Cards -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Shield class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Documents</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.total }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <CheckCircle class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Published</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.published }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-yellow-100 p-2 dark:bg-yellow-900">
                        <AlertCircle class="h-5 w-5 text-yellow-600 dark:text-yellow-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Drafts</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.draft }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-gray-100 p-2 dark:bg-gray-700">
                        <XCircle class="h-5 w-5 text-gray-600 dark:text-gray-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Archived</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.archived }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-1 items-center gap-4">
                    <div class="relative flex-1 max-w-md">
                        <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search documents by title, description, or category..."
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 pl-10 pr-4 py-2 text-sm transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500/20"
                            aria-label="Search documents"
                        />
                    </div>

                    <div class="flex items-center gap-2">
                        <Filter class="h-4 w-4 text-gray-400" />
                        <select
                            v-model="statusFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:border-gray-500 dark:focus:border-blue-500 dark:focus:ring-blue-500/20"
                            aria-label="Filter by status"
                        >
                            <option value="all">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>

                    <div v-if="categories.length > 0" class="flex items-center gap-2">
                        <select
                            v-model="categoryFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:border-gray-500 dark:focus:border-blue-500 dark:focus:ring-blue-500/20"
                            aria-label="Filter by category"
                        >
                            <option value="all">All Categories</option>
                            <option v-for="category in categories" :key="category" :value="category">
                                {{ category }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Sort by:</span>
                    <select
                        v-model="sortBy"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:border-gray-500 dark:focus:border-blue-500 dark:focus:ring-blue-500/20"
                    >
                        <option value="latest">Latest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="title">Title A-Z</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Documents Grid -->
        <div class="space-y-4">
            <template v-if="filteredDocs.length === 0">
                <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 py-12 dark:border-gray-600 dark:bg-gray-800">
                    <Shield class="mb-4 h-12 w-12 text-gray-400" />
                    <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No documents found</h3>
                    <p class="mb-4 text-center text-gray-600 dark:text-gray-400">
                        {{ search || statusFilter !== 'all' || categoryFilter !== 'all' ? 'Try adjusting your search or filters.' : 'Get started by creating your first transparency document.' }}
                    </p>
                    <Link
                        href="/admin/transparency/create"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Plus class="h-4 w-4" />
                        Create First Document
                    </Link>
                </div>
            </template>

            <template v-else>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="doc in filteredDocs"
                        :key="doc.id"
                        class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <!-- Document Header -->
                        <div class="p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        getStatusColor(doc.status)
                                    ]"
                                >
                                    <component :is="getStatusIcon(doc.status)" class="h-3 w-3" />
                                    {{ doc.status.charAt(0).toUpperCase() + doc.status.slice(1) }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ formatDate(doc.published_at) }}
                                </span>
                            </div>

                            <h3 class="mb-2 text-lg font-semibold text-gray-900 line-clamp-2 dark:text-white">
                                {{ doc.title }}
                            </h3>

                            <p v-if="doc.description" class="mb-4 text-sm text-gray-600 line-clamp-3 dark:text-gray-400">
                                {{ doc.description }}
                            </p>

                            <!-- Document Details -->
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                <div v-if="doc.category" class="flex items-center gap-2">
                                    <FileText class="h-4 w-4" />
                                    <span class="font-medium">Category:</span>
                                    <span>{{ doc.category }}</span>
                                </div>
                                <div v-if="doc.file_url" class="flex items-start gap-2">
                                    <div class="mt-0.5 flex-shrink-0">
                                        <span v-if="!isValidUrl(doc.file_url)" class="inline-flex h-4 w-4 items-center justify-center rounded bg-red-100 text-xs font-medium text-red-800 dark:bg-red-900 dark:text-red-200" title="Invalid URL">
                                            <XCircle class="h-3 w-3" />
                                        </span>
                                        <Download v-else class="h-4 w-4 text-gray-500 dark:text-gray-400" />
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1">
                                            <span class="font-medium">File: </span>
                                            <span v-if="!isValidUrl(doc.file_url)" class="text-sm text-red-600 dark:text-red-400">Invalid URL</span>
                                            <template v-else>
                                                <a
                                                    :href="doc.file_url"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="text-blue-600 hover:underline dark:text-blue-400 break-all"
                                                    :title="doc.file_url"
                                                >
                                                    {{ getFileNameFromUrl(doc.file_url).name }}
                                                </a>
                                                <span
                                                    v-if="getFileNameFromUrl(doc.file_url).type"
                                                    :class="[
                                                        'ml-1 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium',
                                                        getFileNameFromUrl(doc.file_url).type === 'pdf' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' :
                                                        getFileNameFromUrl(doc.file_url).type === 'document' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' :
                                                        getFileNameFromUrl(doc.file_url).type === 'image' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' :
                                                        getFileNameFromUrl(doc.file_url).type === 'spreadsheet' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' :
                                                        'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                                                    ]"
                                                >
                                                    {{ getFileNameFromUrl(doc.file_url).type }}
                                                </span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    .{{ getFileNameFromUrl(doc.file_url).extension }}
                                                </span>
                                            </template>
                                        </div>
                                        <div v-if="!isValidUrl(doc.file_url)" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            {{ doc.file_url }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-3">
                                <div class="flex items-center gap-1">
                                    <Link
                                        :href="`/admin/transparency/${doc.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 text-xs font-medium text-blue-600 transition-all duration-200 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:ring-offset-1 dark:text-blue-400 dark:hover:bg-blue-900/30 dark:focus:ring-offset-gray-900"
                                        aria-label="Edit document"
                                    >
                                        <Edit class="h-3 w-3" />
                                        Edit
                                    </Link>
                                    <Link
                                        :href="`/admin/transparency/${doc.id}`"
                                        class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 text-xs font-medium text-green-600 transition-all duration-200 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:ring-offset-1 dark:text-green-400 dark:hover:bg-green-900/30 dark:focus:ring-offset-gray-900"
                                        aria-label="View document"
                                    >
                                        <Eye class="h-3 w-3" />
                                        View
                                    </Link>
                                </div>

                                <button
                                    @click="confirmDelete(doc)"
                                    class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 transition-all duration-200 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:ring-offset-1 dark:text-red-400 dark:hover:bg-red-900/30 dark:focus:ring-offset-gray-900"
                                    aria-label="Delete document"
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
                                >
                                    Delete
                                </button>
<<<<<<< HEAD
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="docs.links" class="mt-4 flex gap-2">
                <Link v-for="link in docs.links" :key="link.url" :href="link.url || '#'" :class="['px-2', { 'font-bold underline': link.active }]">
                    {{ link.label.replace(/<[^>]+>/g, '') }}
                </Link>
            </div>
=======
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="transparencyDocs?.links && transparencyDocs.links.length > 3" class="mt-8 flex justify-center">
                    <nav class="flex items-center gap-1">
                        <Link
                            v-for="(link, index) in transparencyDocs.links"
                            :key="index"
                            :href="link.url || '#'"
                            :class="[
                                'inline-flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors',
                                link.active
                                    ? 'bg-blue-600 text-white dark:bg-blue-500'
                                    : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700',
                                !link.url ? 'pointer-events-none opacity-50' : ''
                            ]"
                        >
                            {{ cleanLabel(link.label) }}
                        </Link>
                    </nav>
                </div>
            </template>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
        </div>
    </AppLayout>
</template>

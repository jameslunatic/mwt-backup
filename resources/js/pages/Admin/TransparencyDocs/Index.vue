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

interface TransparencyDoc {
    id: number;
    title: string;
    description?: string;
    file_url?: string;
    published_at: string;
    status: string;
    category?: string;
}

interface Pagination<T> {
    data: T[];
    prev_page_url?: string | null;
    next_page_url?: string | null;
    links?: any[];
}

const { props } = usePage();
const transparencyDocs = props.transparencyDocs as Pagination<TransparencyDoc>;
const search = ref('');
const statusFilter = ref('all');
const categoryFilter = ref('all');
const sortBy = ref('latest');

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Transparency', href: route('admin.transparencydocs.index') },
    { title: 'Documents', href: '#' },
];

// Filter and sort documents
const filteredDocs = computed(() => {
    let filtered = transparencyDocs.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter((doc: any) => 
            doc.title.toLowerCase().includes(search.value.toLowerCase()) ||
            doc.description?.toLowerCase().includes(search.value.toLowerCase()) ||
            doc.category?.toLowerCase().includes(search.value.toLowerCase())
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((doc: any) => doc.status === statusFilter.value);
    }

    // Category filter
    if (categoryFilter.value !== 'all') {
        filtered = filtered.filter((doc: any) => doc.category === categoryFilter.value);
    }

    // Sort
    filtered.sort((a: any, b: any) => {
        if (sortBy.value === 'latest') {
            return new Date(b.published_at || b.created_at).getTime() - new Date(a.published_at || a.created_at).getTime();
        } else if (sortBy.value === 'oldest') {
            return new Date(a.published_at || a.created_at).getTime() - new Date(b.published_at || b.created_at).getTime();
        } else if (sortBy.value === 'title') {
            return a.title.localeCompare(b.title);
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = transparencyDocs.data?.length || 0;
    const published = transparencyDocs.data?.filter((doc: any) => doc.status === 'published').length || 0;
    const draft = transparencyDocs.data?.filter((doc: any) => doc.status === 'draft').length || 0;
    const archived = transparencyDocs.data?.filter((doc: any) => doc.status === 'archived').length || 0;
    
    return { total, published, draft, archived };
});

// Get unique categories
const categories = computed(() => {
    const cats = transparencyDocs.data?.map((doc: any) => doc.category).filter(Boolean) || [];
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

function cleanLabel(label: string): string {
    const text = label
        .replace(/&laquo;|«/gi, 'Previous')
        .replace(/&raquo;|»/gi, 'Next')
        .replace(/<[^>]*>/g, '')
        .replace(/\b(Previous|Next)\b.*\b\1\b/i, '$1')
        .trim();
    return text;
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <!-- Breadcrumb -->
            <nav class="flex py-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li v-for="(item, index) in breadcrumbs" :key="index" class="inline-flex items-center">
                        <Link v-if="index < breadcrumbs.length - 1" :href="item.href" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                            <template v-if="index === 0">
                                <svg class="w-3 h-3 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L4 10.414V18a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                                </svg>
                            </template>
                            {{ item.title }}
                            <svg v-if="index < breadcrumbs.length - 1" class="w-3 h-3 mx-1 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                        </Link>
                        <span v-else class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">{{ item.title }}</span>
                    </li>
                </ol>
            </nav>
            
            <!-- Page header with title and action button -->
            <div class="flex items-center justify-between pt-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Transparency Documents</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage all transparency documents and public records</p>
                </div>
                <Link :href="route('admin.transparencydocs.create')" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                    <Plus class="w-4 h-4 mr-2" />
                    Add Document
                </Link>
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
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 pl-10 pr-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <Filter class="h-4 w-4 text-gray-400" />
                        <select
                            v-model="statusFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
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
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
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
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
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
                                <div v-if="doc.file_url" class="flex items-center gap-2">
                                    <Download class="h-4 w-4" />
                                    <span class="font-medium">File:</span>
                                    <span class="line-clamp-1">{{ doc.file_url.split('/').pop() }}</span>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-3">
                                <div class="flex items-center gap-1">
                                    <Link
                                        :href="`/admin/transparency/${doc.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900"
                                    >
                                        <Edit class="h-3 w-3" />
                                        Edit
                                    </Link>
                                    <Link
                                        :href="`/admin/transparency/${doc.id}`"
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-green-600 transition-colors hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900"
                                    >
                                        <Eye class="h-3 w-3" />
                                        View
                                    </Link>
                                </div>
                                
                                <button
                                    @click="$inertia.delete(`/admin/transparency/${doc.id}`)"
                                    class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900"
                                >
                                    <Trash2 class="h-3 w-3" />
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div v-if="transparencyDocs.links && transparencyDocs.links.length > 3" class="mt-8 flex justify-center">
                    <nav class="flex items-center gap-1">
                        <Link
                            v-for="link in transparencyDocs.links"
                            :key="link.url"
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
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { 
    Plus, 
    Search, 
    Filter, 
    FileText, 
    Edit,
    Eye,
    Trash2,
    Calendar,
    CheckCircle,
    AlertCircle,
    XCircle,
    Globe,
    Link as LinkIcon
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const pages = usePage().props.pages as any;
const search = ref('');
const statusFilter = ref('all');
const sortBy = ref('latest');
const showDeleteModal = ref(false);
const pageToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Page Management', href: '#' },
];

// Filter and sort pages
const filteredPages = computed(() => {
    let filtered = pages.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter((page: any) => 
            page.title.toLowerCase().includes(search.value.toLowerCase()) ||
            page.slug.toLowerCase().includes(search.value.toLowerCase()) ||
            page.content?.toLowerCase().includes(search.value.toLowerCase())
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((page: any) => page.status === statusFilter.value);
    }

    // Sort
    filtered.sort((a: any, b: any) => {
        if (sortBy.value === 'latest') {
            return new Date(b.updated_at || b.created_at).getTime() - new Date(a.updated_at || a.created_at).getTime();
        } else if (sortBy.value === 'oldest') {
            return new Date(a.updated_at || a.created_at).getTime() - new Date(b.updated_at || b.created_at).getTime();
        } else if (sortBy.value === 'title') {
            return a.title.localeCompare(b.title);
        } else if (sortBy.value === 'slug') {
            return a.slug.localeCompare(b.slug);
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = pages.data?.length || 0;
    const published = pages.data?.filter((page: any) => page.status === 'published').length || 0;
    const draft = pages.data?.filter((page: any) => page.status === 'draft').length || 0;
    const archived = pages.data?.filter((page: any) => page.status === 'archived').length || 0;
    
    return { total, published, draft, archived };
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

const confirmDelete = (page: any) => {
    pageToDelete.value = page;
    showDeleteModal.value = true;
};

const deletePage = () => {
    if (pageToDelete.value) {
        router.delete(`/admin/pages/${pageToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                pageToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                pageToDelete.value = null;
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    pageToDelete.value = null;
};
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Page Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage website pages and content</p>
                </div>
                <Link
                    href="/admin/pages/create"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-4 w-4" />
                    Add Page
                </Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Slug</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Published</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in pages.data" :key="item.id">
                        <td class="border px-4 py-2">{{ item.title }}</td>
                        <td class="border px-4 py-2">{{ item.slug }}</td>
                        <td class="border px-4 py-2">{{ item.status }}</td>
                        <td class="border px-4 py-2">{{ item.published_at ? new Date(item.published_at).toLocaleDateString() : '-' }}</td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/pages/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/pages/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/pages/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    @click="confirmDelete(page)"
                                    class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div v-if="pages.links && pages.links.length > 3" class="mt-8 flex justify-center">
                    <nav class="flex items-center gap-1">
                        <Link
                            v-for="link in pages.links"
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

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Page</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Are you sure you want to delete "{{ pageToDelete?.title }}"? This action cannot be undone.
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
                    @click="deletePage"
                    class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>
</template>

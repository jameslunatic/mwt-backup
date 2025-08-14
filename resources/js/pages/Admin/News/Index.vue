<script setup lang="ts">
import ConfirmModal from '@/components/ConfirmModal.vue';
import EmptyState from '@/components/EmptyState.vue';
import PageHeader from '@/components/PageHeader.vue';
import StatusPill from '@/components/StatusPill.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { showToast } from '@/stores/toast';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Calendar, Clock, FileText, Pencil, Plus, Search, Trash2, Loader2, TrendingUp } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const news = computed(() => page.props.news as any);
const categories = computed(() => (page.props as any).categories || []);
const tags = computed(() => (page.props as any).tags || []);
const selectedCategory = ref<number | ''>(((page.props as any).filters?.category as number) || '');
const selectedTag = ref<number | ''>(((page.props as any).filters?.tag as number) || '');
const search = ref('');
const statusFilter = ref('all');
// Track which rows are updating status to disable selector
const updatingStatusIds = ref<Set<number>>(new Set());
// Track previous status for rollback on error
const previousStatus = new Map<number, string>();
// Delete modal state
const showDeleteModal = ref(false);
const deleting = ref(false);
const itemToDelete = ref<any | null>(null);
const deleteMessage = computed(() =>
    itemToDelete.value ? `Are you sure you want to delete "${itemToDelete.value.title}"? This action cannot be undone.` : '',
);

// News statistics for dashboard overview
const newsStats = computed(() => {
    const data = news.value?.data || [];
    return {
        total: data.length,
        published: data.filter((item: any) => item.status === 'published').length,
        draft: data.filter((item: any) => item.status === 'draft').length,
        thisMonth: data.filter((item: any) => {
            const itemDate = new Date(item.created_at);
            const now = new Date();
            return itemDate.getMonth() === now.getMonth() && itemDate.getFullYear() === now.getFullYear();
        }).length,
    };
});

const filteredNews = computed(() => {
    let filtered = news.value?.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter(
            (item: any) =>
                item.title.toLowerCase().includes(search.value.toLowerCase()) || item.excerpt?.toLowerCase().includes(search.value.toLowerCase()),
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((item: any) => item.status === statusFilter.value);
    }

    // Sort by date (latest first)
    return filtered.sort((a: any, b: any) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime());
});

function applyServerFilters() {
    router.get(
        '/admin/news',
        {
            category: selectedCategory.value || undefined,
            tag: selectedTag.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

function formatDate(dateString: string) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function openDelete(item: any) {
    itemToDelete.value = item;
    showDeleteModal.value = true;
}

function performDelete() {
    if (!itemToDelete.value) return;
    deleting.value = true;
    router.delete(`/admin/news/${itemToDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
        },
        onSuccess: () => {
            showDeleteModal.value = false;
            itemToDelete.value = null;
            // Ensure fresh list after deletion
            router.reload({ only: ['news'] });
            showToast('Article deleted successfully.', 'success');
        },
        onError: (errors) => {
            showToast('Failed to delete the article.', 'error');
            console.error('Delete error', errors);
        },
    });
}

function toggleStatus(article: any, nextStatus: string) {
    if (!nextStatus || nextStatus === article.status) return;
    const id = article.id;
    // Optimistic update
    previousStatus.set(id, article.status);
    article.status = nextStatus;
    updatingStatusIds.value.add(id);
    // Ensure delete modal is not open during status ops
    showDeleteModal.value = false;
    router.patch(
        `/admin/news/${id}`,
        { status: nextStatus },
        {
            preserveScroll: true,
            only: ['news'],
            onSuccess: () => showToast('Status updated.', 'success'),
            onError: () => {
                // Rollback on error
                const prev = previousStatus.get(id);
                if (prev !== undefined) article.status = prev;
                showToast('Failed to update status.', 'error');
            },
            onFinish: () => {
                updatingStatusIds.value.delete(id);
                previousStatus.delete(id);
                showDeleteModal.value = false;
            },
        },
    );
}

function cleanLabel(label: string) {
    return label
        .replace(/&laquo;|«/g, '‹')
        .replace(/&raquo;|»/g, '›')
        .replace(/<[^>]+>/g, '')
        .trim();
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :breadcrumbs="[{ label: 'Dashboard', href: '/admin' }, { label: 'News Management' }]"
            title="News Management"
            subtitle="Manage municipal news, announcements, and updates"
        >
            <template #actions>
                <Link
                    href="/admin/news/create"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="mr-2 -ml-1 h-4 w-4" />
                    Create News
                </Link>
            </template>
        </PageHeader>
        <div class="mx-auto w-full px-4 py-8 sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-4">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <FileText class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">Total Articles</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.total }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <TrendingUp class="h-6 w-6 text-green-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">Published</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.published }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <Clock class="h-6 w-6 text-yellow-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">Draft</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.draft }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <Calendar class="h-6 w-6 text-blue-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">This Month</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.thisMonth }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- News Management Table -->
            <div class="overflow-hidden bg-white shadow sm:rounded-md dark:bg-gray-800">
                <!-- Filters and Search -->
                <div class="border-b border-gray-200 px-4 py-5 sm:p-6 dark:border-gray-700">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="min-w-0">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">News Articles</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage all municipal news and announcements</p>
                        </div>
                        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                            <!-- Search -->
                            <div class="relative w-full sm:w-72 lg:w-80">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <Search class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search news..."
                                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-10 leading-5 placeholder-gray-500 focus:border-blue-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>

                            <!-- Status Filter -->
                            <select
                                v-model="statusFilter"
                                class="block w-full rounded-md border border-gray-300 py-2 pr-10 pl-3 text-base focus:border-blue-500 focus:ring-blue-500 focus:outline-none sm:w-48 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">All Status</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>

                            <!-- Category Filter (server-side) -->
                            <select
                                v-model="selectedCategory"
                                @change="applyServerFilters"
                                class="block w-full rounded-md border border-gray-300 py-2 pr-10 pl-3 text-base focus:border-blue-500 focus:ring-blue-500 focus:outline-none sm:w-56 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option :value="''">All Categories</option>
                                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>

                            <!-- Tag Filter (server-side) -->
                            <select
                                v-model="selectedTag"
                                @change="applyServerFilters"
                                class="block w-full rounded-md border border-gray-300 py-2 pr-10 pl-3 text-base focus:border-blue-500 focus:ring-blue-500 focus:outline-none sm:w-56 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option :value="''">All Tags</option>
                                <option v-for="t in tags" :key="t.id" :value="t.id">{{ t.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- News List -->
                <template v-if="filteredNews.length === 0">
                    <EmptyState title="No news articles" message="Get started by creating your first news article.">
                        <Link
                            href="/admin/news/create"
                            class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                        >
                            <Plus class="mr-2 -ml-1 h-4 w-4" />
                            Create News Article
                        </Link>
                    </EmptyState>
                </template>

                <template v-else>
                    <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                        <li
                            v-for="article in filteredNews"
                            :key="article.id"
                            class="relative flex items-center space-x-4 px-4 py-4 sm:px-6"
                        >
                            <div class="min-w-0 flex-auto">
                                <div class="flex items-center gap-x-3">
                                    <div class="flex-none">
                                         <img class="h-10 w-10 rounded-full object-cover bg-gray-100 dark:bg-gray-700" :src="article.image || '/images/logo.png'" :alt="article.title" />
                                    </div>
                                    <h2 class="min-w-0 text-sm font-semibold leading-6 text-gray-900 dark:text-white">
                                        <Link :href="route('admin.news.show', article.id)" class="flex gap-x-2 truncate">
                                            <span class="absolute inset-x-0 -top-px bottom-0" />
                                            {{ article.title }}
                                        </Link>
                                    </h2>
                                     <StatusPill :status="article.status" />
                                </div>
                                <div class="mt-3 flex items-center gap-x-2.5 text-xs leading-5 text-gray-500 dark:text-gray-400">
                                    <p class="truncate">By {{ article.author?.name || 'N/A' }}</p>
                                    <svg viewBox="0 0 2 2" class="h-0.5 w-0.5 flex-none fill-gray-300">
                                        <circle cx="1" cy="1" r="1" />
                                    </svg>
                                    <p class="whitespace-nowrap">Published on {{ formatDate(article.published_at) }}</p>
                                </div>
                            </div>
                            <div class="relative z-10 flex flex-none items-center gap-x-4">
                                <select
                                    :value="article.status"
                                    @change.stop="(e: any) => toggleStatus(article, e.target.value)"
                                    :disabled="updatingStatusIds.has(article.id)"
                                    class="rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    title="Change status"
                                >
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <Loader2
                                    v-if="updatingStatusIds.has(article.id)"
                                    class="h-4 w-4 animate-spin text-gray-400"
                                    aria-hidden="true"
                                />
                                <Link
                                    :href="route('admin.news.edit', article.id)"
                                    class="inline-flex items-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:hover:bg-gray-600"
                                    title="Edit Article"
                                >
                                    <Pencil class="h-4 w-4" />
                                </Link>
                                <button
                                    @click.stop="openDelete(article)"
                                    class="inline-flex items-center rounded-md p-2 text-gray-400 hover:bg-red-50 hover:text-red-500 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:outline-none dark:hover:bg-red-900"
                                    title="Delete Article"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </li>
                    </ul>

                    <!-- Pagination -->
                    <div v-if="news.links" class="border-t border-gray-200 px-4 py-3 sm:px-6 dark:border-gray-700">
                        <div class="flex items-center justify-between gap-x-4">
                            <div class="flex flex-1 justify-between sm:hidden">
                                <Link
                                    v-if="news.prev_page_url"
                                    :href="news.prev_page_url"
                                    class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Previous
                                </Link>
                                <Link
                                    v-if="news.next_page_url"
                                    :href="news.next_page_url"
                                    class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Next
                                </Link>
                            </div>
                            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        Showing {{ news.from || 1 }} to {{ news.to || filteredNews.length }} of
                                        {{ news.total || filteredNews.length }} results
                                    </p>
                                </div>
                                <div v-if="news.links">
                                    <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                        <Link
                                            v-for="link in news.links"
                                            :key="link.label"
                                            :href="link.url || '#'"
                                            :class="[
                                                'relative inline-flex items-center border px-2 py-2 text-sm font-medium',
                                                link.active
                                                    ? 'z-10 border-blue-500 bg-blue-50 text-blue-600 dark:border-blue-600 dark:bg-blue-900 dark:text-blue-200'
                                                    : 'border-gray-300 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700',
                                                link.url ? 'hover:bg-gray-50' : 'cursor-not-allowed opacity-50',
                                            ]"
                                            v-html="cleanLabel(link.label)"
                                        />
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </AppLayout>
    <!-- Delete Confirmation Modal -->
    <ConfirmModal
        v-if="showDeleteModal"
        v-model="showDeleteModal"
        title="Delete Article"
        :message="deleteMessage"
        confirmText="Delete"
        cancelText="Cancel"
        :loading="deleting"
        @confirm="performDelete"
    />
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    line-clamp: 2;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    line-clamp: 3;
    -webkit-line-clamp: 3;

    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

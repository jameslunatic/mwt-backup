<script setup lang="ts">
import ConfirmModal from '@/components/ConfirmModal.vue';
import EmptyState from '@/components/EmptyState.vue';
import StatusPill from '@/components/StatusPill.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { showToast } from '@/stores/toast';
import { Link, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { debounce } from 'lodash';
import { Calendar, Clock, FileText, Loader2, Pencil, Plus, Search, Trash2, TrendingUp, X } from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

import type { Category, NewsItem, PaginatedResponse, Tag } from '@/types/inertia';

interface Filters {
    search: string;
    status: string;
    categories: number[];
    tags: number[];
}

const page = usePage();

// Page props
const news = computed(() => page.props.news as PaginatedResponse<NewsItem>);
const categories = computed(() => page.props.categories as Category[]);
const tags = computed(() => page.props.tags as Tag[]);

// Filters (initialized once from props)
const filters = ref<Filters>({
    search: (page.props.filters as any)?.search || '',
    status: (page.props.filters as any)?.status || 'all',
    categories: Array.isArray((page.props.filters as any)?.categories) ? (page.props.filters as any).categories : [],
    tags: Array.isArray((page.props.filters as any)?.tags) ? (page.props.filters as any).tags : [],
});

// Track active filters
const hasActiveFilters = computed(() => {
    return filters.value.search !== '' || filters.value.status !== 'all' || filters.value.categories.length > 0 || filters.value.tags.length > 0;
});

// Debounced apply
const applyFilters = debounce(() => {
    const params: any = {
        search: filters.value.search || undefined,
        status: filters.value.status !== 'all' ? filters.value.status : undefined,
        categories: filters.value.categories.length ? filters.value.categories : undefined,
        tags: filters.value.tags.length ? filters.value.tags : undefined,
    };

    router.get('/admin/news', params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ['news'], // only reload news data
    });
}, 500);

// Watch filters for changes
watch(
    () => ({ ...filters.value }),
    () => {
        applyFilters();
    },
    { deep: true },
);

// Clear all
function clearAllFilters() {
    filters.value = { search: '', status: 'all', categories: [], tags: [] };
}

// Remove specific filter
function removeFilter(key: string, value?: number) {
    if (key === 'categories' && typeof value === 'number') {
        filters.value.categories = filters.value.categories.filter((id) => id !== value);
    } else if (key === 'tags' && typeof value === 'number') {
        filters.value.tags = filters.value.tags.filter((id) => id !== value);
    } else if (key === 'status') {
        filters.value.status = 'all';
    } else if (key === 'search') {
        filters.value.search = '';
    }
}

// Status handling
const updatingStatusIds = ref<Set<number>>(new Set());
const previousStatus = new Map<number, string>();

async function toggleStatus(article: NewsItem, nextStatus: 'draft' | 'published' | 'archived') {
    if (!article.id) return;
    const currentStatus = article.status;
    previousStatus.set(article.id, currentStatus);
    updatingStatusIds.value.add(article.id);

    try {
        const idx = news.value.data.findIndex((a) => a.id === article.id);
        if (idx !== -1) news.value.data[idx].status = nextStatus;

        await axios.patch(route('admin.news.status', article.id), { status: nextStatus });
        showToast(`Status updated to ${nextStatus}`, 'success');
    } catch (error) {
        console.error(error);
        showToast('Failed to update status', 'error');
        const idx = news.value.data.findIndex((a) => a.id === article.id);
        if (idx !== -1) news.value.data[idx].status = currentStatus;
    } finally {
        updatingStatusIds.value.delete(article.id);
        previousStatus.delete(article.id);
    }
}

// Delete handling
const showDeleteModal = ref(false);
const deleting = ref(false);
const itemToDelete = ref<NewsItem | null>(null);

const deleteMessage = computed(() => (itemToDelete.value ? `Are you sure you want to delete "${itemToDelete.value.title}"?` : ''));

function openDelete(item: NewsItem) {
    itemToDelete.value = item;
    showDeleteModal.value = true;
}

function performDelete() {
    if (!itemToDelete.value) return;
    deleting.value = true;
    router.delete(`/admin/news/${itemToDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => (deleting.value = false),
        onSuccess: () => {
            showDeleteModal.value = false;
            itemToDelete.value = null;
            router.reload({ only: ['news'] });
            showToast('Article deleted successfully', 'success');
        },
        onError: () => showToast('Failed to delete article', 'error'),
    });
}

// Dropdowns
const showCategoryDropdown = ref(false);
const showTagDropdown = ref(false);
const categoryDropdownRef = ref<HTMLElement | null>(null);
const tagDropdownRef = ref<HTMLElement | null>(null);

function toggleCategoryDropdown() {
    showCategoryDropdown.value = !showCategoryDropdown.value;
    if (showCategoryDropdown.value) showTagDropdown.value = false;
}
function toggleTagDropdown() {
    showTagDropdown.value = !showTagDropdown.value;
    if (showTagDropdown.value) showCategoryDropdown.value = false;
}
function closeDropdowns() {
    showCategoryDropdown.value = false;
    showTagDropdown.value = false;
}
function handleDocumentClick(e: MouseEvent) {
    const target = e.target as Node;
    if (categoryDropdownRef.value && !categoryDropdownRef.value.contains(target)) showCategoryDropdown.value = false;
    if (tagDropdownRef.value && !tagDropdownRef.value.contains(target)) showTagDropdown.value = false;
}
function onKeyDown(e: KeyboardEvent) {
    if (e.key === 'Escape') closeDropdowns();
}
onMounted(() => {
    document.addEventListener('click', handleDocumentClick);
    document.addEventListener('keydown', onKeyDown);
});
onBeforeUnmount(() => {
    document.removeEventListener('click', handleDocumentClick);
    document.removeEventListener('keydown', onKeyDown);
});

// Helpers
const newsStats = computed(() => {
    const data = news.value?.data || [];
    return {
        total: data.length,
        published: data.filter((i) => i.status === 'published').length,
        draft: data.filter((i) => i.status === 'draft').length,
        thisMonth: data.filter((i) => {
            const d = new Date(i.created_at);
            const now = new Date();
            return d.getMonth() === now.getMonth() && d.getFullYear() === now.getFullYear();
        }).length,
    };
});
const filteredNews = computed(() => news.value?.data || []);

function getFilterLabel(type: string, value: number) {
    if (!value) return '';
    if (type === 'category') return categories.value.find((c) => c.id === value)?.name || '';
    if (type === 'tag') return tags.value.find((t) => t.id === value)?.name || '';
    if (type === 'status') return value.toString().charAt(0).toUpperCase() + value.toString().slice(1);
    return value.toString();
}
function formatDate(dateString: string) {
    if (!dateString) return '-';
    const d = new Date(dateString);
    return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
}
function getPaginationLabel(label: string): string {
    return label
        .replace(/&laquo;/g, '«')
        .replace(/&raquo;/g, '»')
        .replace('Previous', '‹')
        .replace('Next', '›');
}
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'News Management', href: '/admin/news' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">News Management</h1>
                <p class="text-white">Manage municipal news, announcements, and updates</p>
            </div>
            <Link
                href="/admin/news/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Create News
            </Link>
        </div>

        <div class="mx-auto w-full px-4 py-1 sm:px-6 lg:px-8">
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
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <!-- Title + Subtitle -->
                        <div class="min-w-0 flex-shrink">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">News Articles</h3>
                            <p class="mt-1 max-w-prose text-sm text-gray-500 dark:text-gray-400">Manage all municipal news and announcements</p>
                        </div>

                        <!-- Filters -->
                        <div class="flex w-full flex-wrap gap-3 lg:w-auto">
                            <!-- Search -->
                            <div class="relative min-w-[180px] flex-grow sm:w-64 sm:flex-grow-0 lg:w-72">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <Search class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    v-model="filters.search"
                                    type="text"
                                    placeholder="Search news..."
                                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-10 leading-5 placeholder-gray-500 focus:border-blue-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>

                            <!-- Status Filter -->
                            <select
                                v-model="filters.status"
                                class="block w-full rounded-md border border-gray-300 py-2 pr-10 pl-3 text-base focus:border-blue-500 focus:ring-blue-500 focus:outline-none sm:w-44 sm:text-sm lg:w-48 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">All Status</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>

                            <!-- Category Dropdown -->
                            <div class="relative w-full sm:w-48 lg:w-56" ref="categoryDropdownRef">
                                <button
                                    type="button"
                                    @click="toggleCategoryDropdown"
                                    :aria-expanded="showCategoryDropdown"
                                    class="inline-flex w-full items-center justify-between rounded-md border border-gray-300 bg-white px-3 py-2 text-left text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <span class="truncate">
                                        <template v-if="filters.categories.length === 0">All Categories</template>
                                        <template v-else-if="filters.categories.length <= 2">
                                            {{ filters.categories.map((id) => getFilterLabel('category', id)).join(', ') }}
                                        </template>
                                        <template v-else>{{ filters.categories.length }} selected</template>
                                    </span>
                                    <svg class="ml-2 h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                                        <path d="M6 8l4 4 4-4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>

                                <div
                                    v-show="showCategoryDropdown"
                                    class="absolute z-10 mt-1 max-h-48 w-full overflow-y-auto rounded-md border border-gray-200 bg-white p-2 shadow-lg dark:border-gray-700 dark:bg-gray-800"
                                >
                                    <label v-for="category in categories" :key="category.id" class="flex items-center space-x-2 px-1 py-1">
                                        <input
                                            type="checkbox"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            v-model="filters.categories"
                                            :value="category.id"
                                        />
                                        <span class="text-sm text-gray-700 dark:text-gray-200">{{ category.name }}</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Tag Dropdown -->
                            <div class="relative w-full sm:w-48 lg:w-56" ref="tagDropdownRef">
                                <button
                                    type="button"
                                    @click="toggleTagDropdown"
                                    :aria-expanded="showTagDropdown"
                                    class="inline-flex w-full items-center justify-between rounded-md border border-gray-300 bg-white px-3 py-2 text-left text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <span class="truncate">
                                        <template v-if="filters.tags.length === 0">All Tags</template>
                                        <template v-else-if="filters.tags.length <= 2">
                                            {{ filters.tags.map((id) => getFilterLabel('tag', id)).join(', ') }}
                                        </template>
                                        <template v-else>{{ filters.tags.length }} selected</template>
                                    </span>
                                    <svg class="ml-2 h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                                        <path d="M6 8l4 4 4-4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>

                                <div
                                    v-show="showTagDropdown"
                                    class="absolute z-50 mt-1 max-h-48 w-full overflow-y-auto rounded-md border border-gray-200 bg-white p-2 shadow-lg dark:border-gray-700 dark:bg-gray-800"
                                >
                                    <label v-for="tag in tags" :key="tag.id" class="flex items-center space-x-2 px-1 py-1">
                                        <input
                                            type="checkbox"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            v-model="filters.tags"
                                            :value="tag.id"
                                        />
                                        <span class="text-sm text-gray-700 dark:text-gray-200">{{ tag.name }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Filters -->
                <div v-if="hasActiveFilters" class="border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-700/50">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Filters:</span>

                        <!-- Search Filter -->
                        <span
                            v-if="filters.search"
                            class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-800 dark:bg-gray-600 dark:text-gray-200"
                        >
                            Search: "{{ filters.search }}"
                            <button
                                @click="filters.search = ''"
                                class="ml-1.5 inline-flex items-center justify-center rounded-full bg-gray-200 p-0.5 text-gray-500 hover:bg-gray-300 dark:bg-gray-500 dark:text-gray-300 dark:hover:bg-gray-400"
                            >
                                <X class="h-3 w-3" />
                            </button>
                        </span>

                        <!-- Status Filter -->
                        <span
                            v-if="filters.status !== 'all'"
                            class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-800 dark:bg-blue-900/40 dark:text-blue-200"
                        >
                            Status: {{ filters.status.charAt(0).toUpperCase() + filters.status.slice(1) }}
                            <button
                                @click="filters.status = 'all'"
                                class="ml-1.5 inline-flex items-center justify-center rounded-full bg-blue-100 p-0.5 text-blue-500 hover:bg-blue-200 dark:bg-blue-800/40 dark:text-blue-300 dark:hover:bg-blue-700/50"
                            >
                                <X class="h-3 w-3" />
                            </button>
                        </span>

                        <!-- Category Filters (multi) -->
                        <span
                            v-for="cid in filters.categories"
                            :key="'cat-' + cid"
                            class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-800 dark:bg-green-900/40 dark:text-green-200"
                        >
                            Category: {{ getFilterLabel('category', cid) }}
                            <button
                                @click="removeFilter('categories', cid)"
                                class="ml-1.5 inline-flex items-center justify-center rounded-full bg-green-100 p-0.5 text-green-500 hover:bg-green-200 dark:bg-green-800/40 dark:text-green-300 dark:hover:bg-green-700/50"
                            >
                                <X class="h-3 w-3" />
                            </button>
                        </span>

                        <!-- Tag Filters (multi) -->
                        <span
                            v-for="tid in filters.tags"
                            :key="'tag-' + tid"
                            class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-800 dark:bg-purple-900/40 dark:text-purple-200"
                        >
                            Tag: {{ getFilterLabel('tag', tid) }}
                            <button
                                @click="removeFilter('tags', tid)"
                                class="ml-1.5 inline-flex items-center justify-center rounded-full bg-purple-100 p-0.5 text-purple-500 hover:bg-purple-200 dark:bg-purple-800/40 dark:text-purple-300 dark:hover:bg-purple-700/50"
                            >
                                <X class="h-3 w-3" />
                            </button>
                        </span>

                        <!-- Clear All Button -->
                        <button
                            @click="clearAllFilters"
                            class="ml-2 text-xs font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                        >
                            Clear all
                        </button>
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
                        <li v-for="article in filteredNews" :key="article.id" class="relative flex items-center space-x-4 px-4 py-4 sm:px-6">
                            <div class="min-w-0 flex-auto">
                                <div class="flex items-center gap-x-3">
                                    <div class="flex-none">
                                        <img
                                            class="h-10 w-10 rounded-full bg-gray-100 object-cover dark:bg-gray-700"
                                            :src="article.image || '/images/logo.png'"
                                            :alt="article.title"
                                        />
                                    </div>
                                    <h2 class="min-w-0 text-sm leading-6 font-semibold text-gray-900 dark:text-white">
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
                                    <p class="whitespace-nowrap">
                                        {{ article.published_at ? `Published on ${formatDate(article.published_at)}` : 'Not published' }}
                                    </p>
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
                                <Loader2 v-if="updatingStatusIds.has(article.id)" class="h-4 w-4 animate-spin text-gray-400" aria-hidden="true" />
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
                                        <template v-for="link in news.links" :key="link.label">
                                            <template v-if="link.url">
                                                <Link
                                                    :href="link.url"
                                                    :class="[
                                                        'relative inline-flex items-center border px-2 py-2 text-sm font-medium',
                                                        link.active
                                                            ? 'z-10 border-blue-500 bg-blue-50 text-blue-600 dark:border-blue-600 dark:bg-blue-900 dark:text-blue-200'
                                                            : 'border-gray-300 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700',
                                                        'hover:bg-gray-50',
                                                    ]"
                                                >
                                                    {{ getPaginationLabel(link.label) }}
                                                </Link>
                                            </template>
                                            <template v-else>
                                                <span
                                                    :class="[
                                                        'relative inline-flex items-center border px-2 py-2 text-sm font-medium',
                                                        'border-gray-300 bg-white text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400',
                                                        'cursor-not-allowed opacity-50',
                                                    ]"
                                                >
                                                    {{ getPaginationLabel(link.label) }}
                                                </span>
                                            </template>
                                        </template>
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

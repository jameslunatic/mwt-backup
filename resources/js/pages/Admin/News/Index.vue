<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import ConfirmModal from '@/components/ConfirmModal.vue';
import StatusPill from '@/components/StatusPill.vue';
import EmptyState from '@/components/EmptyState.vue';
import PageHeader from '@/components/PageHeader.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Eye, Pencil, Trash2, Plus, Search, Calendar, FileText, TrendingUp, Clock } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { showToast } from '@/stores/toast';

const news = computed(() => usePage().props.news as any);
const search = ref('');
const statusFilter = ref('all');
// Delete modal state
const showDeleteModal = ref(false);
const deleting = ref(false);
const itemToDelete = ref<any | null>(null);
const deleteMessage = computed(() =>
    itemToDelete.value
        ? `Are you sure you want to delete "${itemToDelete.value.title}"? This action cannot be undone.`
        : ''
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
        }).length
    };
});

const filteredNews = computed(() => {
    let filtered = news.value?.data || [];
    
    // Search filter
    if (search.value) {
        filtered = filtered.filter((item: any) => 
            item.title.toLowerCase().includes(search.value.toLowerCase()) ||
            item.excerpt?.toLowerCase().includes(search.value.toLowerCase())
        );
    }
    
    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((item: any) => item.status === statusFilter.value);
    }
    
    // Sort by date (latest first)
    return filtered.sort((a: any, b: any) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime());
});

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
    router.delete(`/admin/news/${itemToDelete.value.id}` , {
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
    router.patch(`/admin/news/${id}`, { status: nextStatus }, {
        preserveScroll: true,
        only: ['news'],
        onSuccess: () => showToast('Status updated.', 'success'),
        onError: () => showToast('Failed to update status.', 'error'),
    });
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
            :breadcrumbs="[
                { label: 'Dashboard', href: '/admin' },
                { label: 'News Management' }
            ]"
            title="News Management"
            subtitle="Manage municipal news, announcements, and updates"
        >
            <template #actions>
                <Link
                    href="/admin/news/create"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="-ml-1 mr-2 h-4 w-4" />
                    Create News
                </Link>
            </template>
        </PageHeader>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <FileText class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Total Articles</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.total }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow rounded-lg dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <TrendingUp class="h-6 w-6 text-green-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Published</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.published }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow rounded-lg dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <Clock class="h-6 w-6 text-yellow-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Draft</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.draft }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow rounded-lg dark:bg-gray-800">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <Calendar class="h-6 w-6 text-blue-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">This Month</dt>
                                    <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ newsStats.thisMonth }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- News Management Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md dark:bg-gray-800">
                <!-- Filters and Search -->
                <div class="px-4 py-5 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">News Articles</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage all municipal news and announcements</p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3 sm:items-center w-full sm:w-auto">
                            <!-- Search -->
                            <div class="relative w-full sm:w-72 lg:w-80">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <Search class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search news..."
                                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>
                            
                            <!-- Status Filter -->
                            <select
                                v-model="statusFilter"
                                class="block w-full sm:w-48 pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            >
                                <option value="all">All Status</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- News List -->
                <template v-if="filteredNews.length === 0">
                    <EmptyState title="No news articles" message="Get started by creating your first news article.">
                        <Link
                            href="/admin/news/create"
                            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        >
                            <Plus class="-ml-1 mr-2 h-4 w-4" />
                            Create News Article
                        </Link>
                    </EmptyState>
                </template>
                
                <template v-else>
                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                        <li v-for="article in filteredNews" :key="article.id" class="px-4 py-4 sm:px-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <img v-if="article.image" :src="article.image" :alt="article.title" loading="lazy" class="h-10 w-10 rounded-lg object-cover" />
                                            <div v-else class="h-10 w-10 rounded-lg bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                                <FileText class="h-5 w-5 text-gray-400" />
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <h3 class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ article.title }}</h3>
                                                <StatusPill :status="article.status" />
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 line-clamp-1">{{ article.excerpt || 'No excerpt available' }}</p>
                                            <div class="mt-1 flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400">
                                                <span>{{ formatDate(article.created_at) }}</span>
                                                <span v-if="article.author">by {{ article.author }}</span>
                                                <span v-if="article.category" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                    {{ article.category }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <Link
                                        :href="`/admin/news/${article.id}`"
                                        class="inline-flex items-center p-2 border border-transparent rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                        title="View Article"
                                    >
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                    <select
                                        :value="article.status"
                                        @change="(e:any)=>toggleStatus(article, e.target.value)"
                                        class="text-xs rounded-md border border-gray-300 bg-white px-2 py-1 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        title="Change status"
                                    >
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                    <Link
                                        :href="`/admin/news/${article.id}/edit`"
                                        class="inline-flex items-center p-2 border border-transparent rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                        title="Edit Article"
                                    >
                                        <Pencil class="h-4 w-4" />
                                    </Link>
                                    <button
                                        @click="openDelete(article)"
                                        class="inline-flex items-center p-2 border border-transparent rounded-md text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                        title="Delete Article"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </li>
                        </ul>

                        <!-- Pagination -->
                        <div v-if="news.links" class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <Link
                                    v-if="news.prev_page_url"
                                    :href="news.prev_page_url"
                                    class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Previous
                                </Link>
                                <Link
                                    v-if="news.next_page_url"
                                    :href="news.next_page_url"
                                    class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Next
                                </Link>
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        Showing {{ news.from || 1 }} to {{ news.to || filteredNews.length }} of {{ news.total || filteredNews.length }} results
                                    </p>
                                </div>
                                <div v-if="news.links">
                                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                        <Link
                                            v-for="link in news.links"
                                            :key="link.label"
                                            :href="link.url || '#'"
                                            :class="[
                                                'relative inline-flex items-center px-2 py-2 border text-sm font-medium',
                                                link.active
                                                    ? 'z-10 bg-blue-50 border-blue-500 text-blue-600 dark:bg-blue-900 dark:border-blue-600 dark:text-blue-200'
                                                    : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700',
                                                link.url ? 'hover:bg-gray-50' : 'cursor-not-allowed opacity-50'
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
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

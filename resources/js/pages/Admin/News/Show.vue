<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { showToast } from '@/stores/toast';

const { news } = usePage().props as any;

function copyPublicLink() {
    if (!news?.slug) return;
    const url = `${window.location.origin}/news/${news.slug}`;
    navigator.clipboard
        ?.writeText(url)
        .then(() => showToast('Public link copied to clipboard.', 'success'))
        .catch(() => showToast('Failed to copy link.', 'error'));
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :breadcrumbs="[{ label: 'Dashboard', href: '/admin' }, { label: 'News Management', href: '/admin/news' }, { label: 'View Article' }]"
            title="View News Article"
        >
            <template #actions>
                <Link
                    :href="`/admin/news/${news.id}/edit`"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    Edit Article
                </Link>
                <Link
                    href="/admin/news"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    Back to News
                </Link>
            </template>
        </PageHeader>

        <div class="mx-auto w-full px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="px-6 py-8">
                            <!-- Title & Subheader -->
                            <div class="mb-6">
                                <h2 class="mb-3 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ news.title }}</h2>
                                <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                            news.status === 'published'
                                                ? 'border-green-200 bg-green-100 text-green-800 dark:border-green-700 dark:bg-green-900 dark:text-green-200'
                                                : news.status === 'draft'
                                                  ? 'border-yellow-200 bg-yellow-100 text-yellow-800 dark:border-yellow-700 dark:bg-yellow-900 dark:text-yellow-200'
                                                  : 'border-gray-200 bg-gray-100 text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200',
                                        ]"
                                    >
                                        {{ news.status }}
                                    </span>
                                    <span v-if="news.published_at">
                                        Published: {{ new Date(news.published_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}
                                    </span>
                                    <span v-if="news.author">by {{ (news.author && news.author.name) ? news.author.name : news.author }}</span>
                                </div>
                            </div>

                            <!-- Featured Image -->
                            <div v-if="news.image" class="mb-8">
                                <img :src="news.image" :alt="news.title" class="max-h-96 w-full rounded-lg object-cover shadow" />
                            </div>

                            <!-- Excerpt -->
                            <div v-if="news.excerpt" class="mb-6 rounded-lg border-l-4 border-blue-500 bg-gray-50 p-4 dark:bg-gray-700">
                                <p class="text-lg italic text-gray-700 dark:text-gray-300">{{ news.excerpt }}</p>
                            </div>

                            <!-- Body -->
                            <div class="prose prose-lg dark:prose-invert max-w-none" v-html="news.body"></div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-1">
                    <div class="lg:sticky lg:top-24 space-y-4">
                        <!-- Actions -->
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <div class="flex flex-col gap-2">
                                <Link
                                    :href="`/admin/news/${news.id}/edit`"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-all hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                                >
                                    Edit Article
                                </Link>
                                <button
                                    type="button"
                                    @click="copyPublicLink"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-all hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                >
                                    Copy public link
                                </button>
                                <Link
                                    href="/admin/news"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-all hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                >
                                    Back to News
                                </Link>
                            </div>
                        </div>

                        <!-- Categories & Tags -->
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-gray-300">Categories & Tags</h3>
                            
                            <!-- Categories -->
                            <div class="mb-4">
                                <h4 class="mb-2 flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-1.5 h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 9h16"/>
                                        <path d="M4 15h16"/>
                                        <path d="M10 3L8 21"/>
                                        <path d="M16 3l-2 18"/>
                                    </svg>
                                    Categories
                                </h4>
                                <div v-if="news.categories?.length" class="flex flex-wrap gap-2">
                                    <Link 
                                        v-for="category in news.categories" 
                                        :key="'cat-'+category.id"
                                        :href="`/admin/news?category=${category.id}`"
                                        class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 transition-colors hover:bg-blue-100 dark:bg-blue-900/40 dark:text-blue-200 dark:hover:bg-blue-800/60 border border-blue-200 dark:border-blue-700"
                                    >
                                        {{ category.name }}
                                    </Link>
                                </div>
                                <p v-else class="text-xs text-gray-500 dark:text-gray-400">No categories assigned</p>
                            </div>

                            <!-- Tags -->
                            <div class="mb-4">
                                <h4 class="mb-2 flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-1.5 h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/>
                                        <path d="M7 7h.01"/>
                                    </svg>
                                    Tags
                                </h4>
                                <div v-if="news.tags?.length" class="flex flex-wrap gap-2">
                                    <Link 
                                        v-for="tag in news.tags" 
                                        :key="'tag-'+tag.id"
                                        :href="`/admin/news?tag=${tag.id}`"
                                        class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-700 transition-colors hover:bg-purple-100 dark:bg-purple-900/40 dark:text-purple-200 dark:hover:bg-purple-800/60 border border-purple-200 dark:border-purple-700"
                                    >
                                        #{{ tag.name }}
                                    </Link>
                                </div>
                                <p v-else class="text-xs text-gray-500 dark:text-gray-400">No tags assigned</p>
                            </div>
                        </div>

                        <!-- Meta -->
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-gray-300">Article Details</h3>
                            <dl class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                                    <dd>
                                        <span
                                            :class="[
                                                'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                                news.status === 'published'
                                                    ? 'border-green-200 bg-green-100 text-green-800 dark:border-green-700 dark:bg-green-900 dark:text-green-200'
                                                    : news.status === 'draft'
                                                      ? 'border-yellow-200 bg-yellow-100 text-yellow-800 dark:border-yellow-700 dark:bg-yellow-900 dark:text-yellow-200'
                                                      : 'border-gray-200 bg-gray-100 text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200',
                                            ]"
                                        >
                                            {{ news.status }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="flex items-center justify-between" v-if="news.published_at">
                                    <dt class="text-gray-500 dark:text-gray-400">Published</dt>
                                    <dd>{{ new Date(news.published_at).toLocaleString() }}</dd>
                                </div>
                                <div class="flex items-center justify-between" v-if="news.author">
                                    <dt class="text-gray-500 dark:text-gray-400">Author</dt>
                                    <dd>{{ (news.author && news.author.name) ? news.author.name : news.author }}</dd>
                                </div>
                                <div class="flex items-center justify-between" v-if="news.slug">
                                    <dt class="text-gray-500 dark:text-gray-400">Slug</dt>
                                    <dd class="truncate">{{ news.slug }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Created</dt>
                                    <dd>{{ new Date(news.created_at).toLocaleString() }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Updated</dt>
                                    <dd>{{ new Date(news.updated_at).toLocaleString() }}</dd>
                                </div>
                                <div v-if="news.categories?.length" class="space-y-1">
                                    <dt class="text-gray-500 dark:text-gray-400">Categories</dt>
                                    <dd class="flex flex-wrap gap-1">
                                        <span v-for="c in news.categories" :key="c.id" class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900/40 dark:text-blue-200 border border-blue-200 dark:border-blue-700">
                                            {{ c.name }}
                                        </span>
                                    </dd>
                                </div>
                                <div v-if="news.tags?.length" class="space-y-1">
                                    <dt class="text-gray-500 dark:text-gray-400">Tags</dt>
                                    <dd class="flex flex-wrap gap-1">
                                        <span v-for="t in news.tags" :key="t.id" class="inline-flex items-center rounded-full bg-purple-50 px-2 py-0.5 text-xs font-medium text-purple-700 dark:bg-purple-900/40 dark:text-purple-200 border border-purple-200 dark:border-purple-700">
                                            #{{ t.name }}
                                        </span>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>

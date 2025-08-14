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
                                    <span v-if="news.author">by {{ news.author }}</span>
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

                        <!-- Meta -->
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-700 dark:text-gray-300">Details</h3>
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
                                    <dd>{{ news.author }}</dd>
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
                            </dl>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>

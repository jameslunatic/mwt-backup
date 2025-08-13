<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/PageHeader.vue';
import { Link, usePage } from '@inertiajs/vue3';

const { news } = usePage().props as any;
</script>

<template>
    <AppLayout>
        <PageHeader
            :breadcrumbs="[
                { label: 'Dashboard', href: '/admin' },
                { label: 'News Management', href: '/admin/news' },
                { label: 'View Article' }
            ]"
            title="View News Article"
        >
            <template #actions>
                <Link
                    :href="`/admin/news/${news.id}/edit`"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    Edit Article
                </Link>
                <Link
                    href="/admin/news"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    Back to News
                </Link>
            </template>
        </PageHeader>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Article Content -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-6 py-8">
                    <!-- Article Header -->
                    <div class="mb-6">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ news.title }}</h2>
                        <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                            <span
                                :class="[
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border',
                                    news.status === 'published' 
                                        ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700'
                                        : news.status === 'draft'
                                        ? 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700'
                                        : 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700'
                                ]"
                            >
                                {{ news.status }}
                            </span>
                            <span v-if="news.published_at">Published: {{ new Date(news.published_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
                            <span v-if="news.author">by {{ news.author }}</span>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    <div v-if="news.image" class="mb-8">
                        <img :src="news.image" :alt="news.title" class="w-full max-h-96 object-cover rounded-lg shadow-lg" />
                    </div>

                    <!-- Excerpt -->
                    <div v-if="news.excerpt" class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border-l-4 border-blue-500">
                        <p class="text-lg text-gray-700 dark:text-gray-300 italic">{{ news.excerpt }}</p>
                    </div>

                    <!-- Article Body -->
                    <div class="prose prose-lg max-w-none dark:prose-invert mb-8" v-html="news.body"></div>

                    <!-- Article Meta -->
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="text-sm text-gray-500 dark:text-gray-400 space-y-1">
                            <p><strong>Created:</strong> {{ new Date(news.created_at).toLocaleString() }}</p>
                            <p><strong>Last updated:</strong> {{ new Date(news.updated_at).toLocaleString() }}</p>
                            <p v-if="news.slug"><strong>Slug:</strong> {{ news.slug }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

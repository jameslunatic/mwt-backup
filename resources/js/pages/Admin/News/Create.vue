<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import PhotoInput from '@/components/PhotoInput.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { showToast } from '@/stores/toast';
import { Save, Calendar, FileText, Image, Type, AlignLeft } from 'lucide-vue-next';
import PageHeader from '@/components/PageHeader.vue';

const form = useForm({
    title: '',
    slug: '',
    excerpt: '',
    body: '',
    image: '',
    published_at: '',
    status: 'draft',
});

function updateSlug() {
    if (!form.slug || form.slug.trim().length === 0) {
        form.slug = form.title
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/\p{Diacritic}/gu, '')
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :breadcrumbs="[
                { label: 'Dashboard', href: '/admin' },
                { label: 'News Management', href: '/admin/news' },
                { label: 'Create Article' }
            ]"
            title="Create News Article"
            subtitle="Fill out the details below to add a new news article."
        >
            <template #actions>
                <Link href="/admin/news" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                    Back to News
                </Link>
            </template>
        </PageHeader>

        <!-- Centered container -->
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-1">
                <div class="space-y-6">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Article Details</h2>

                        <div class="space-y-4">
                            <!-- Title -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <Type class="inline h-4 w-4 mr-1" />
                                    Article Title *
                                </label>
                                <input 
                                    v-model="form.title" 
                                    type="text" 
                                    @input="updateSlug"
                                    placeholder="Enter article title..."
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400" 
                                    required 
                                />
                                <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                            </div>

                            <!-- Slug -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <FileText class="inline h-4 w-4 mr-1" />
                                    URL Slug
                                </label>
                                <input 
                                    v-model="form.slug" 
                                    type="text" 
                                    placeholder="article-url-slug"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400" 
                                />
                                <div v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to auto-generate from title</p>
                            </div>

                            <!-- Excerpt -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <AlignLeft class="inline h-4 w-4 mr-1" />
                                    Excerpt
                                </label>
                                <textarea 
                                    v-model="form.excerpt" 
                                    rows="3"
                                    placeholder="Brief summary of the article..."
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                ></textarea>
                                <div v-if="form.errors.excerpt" class="mt-1 text-sm text-red-600">{{ form.errors.excerpt }}</div>
                            </div>

                        <!-- Featured Image -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Image class="inline h-4 w-4 mr-1" />
                                Featured Image
                            </label>
                            <PhotoInput
                                v-model="form.image"
                                label="Featured Image"
                                placeholder="Enter image URL, upload, or paste from clipboard"
                                :error="form.errors.image"
                                aspect-ratio="16/9"
                                accept="image/png,image/jpeg,image/webp"
                                :required="false"
                                help-text="Recommended size: 1200x675px (16:9 aspect ratio)"
                                @error="(message) => { form.errors.image = message }"
                            />
                        </div>

                            <!-- Published Date -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <Calendar class="inline h-4 w-4 mr-1" />
                                    Publish Date
                                </label>
                                <input 
                                    v-model="form.published_at" 
                                    type="datetime-local" 
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white" 
                                />
                                <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                <select 
                                    v-model="form.status" 
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Article Content</h2>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Content *</label>
                            <textarea 
                                v-model="form.body" 
                                rows="12"
                                placeholder="Write your article content here..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400" 
                                required
                            ></textarea>
                            <div v-if="form.errors.body" class="mt-1 text-sm text-red-600">{{ form.errors.body }}</div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-3">
                        <Link
                            href="/admin/news"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-3 text-gray-700 transition-all hover:bg-gray-50 hover:shadow-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            @click="form.post('/admin/news', { onSuccess: () => { showToast('Article created successfully.', 'success'); router.visit('/admin/news'); }, onError: () => showToast('Failed to create article.', 'error') })"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                        >
                            <Save class="h-4 w-4" />
                            {{ form.processing ? 'Creating...' : 'Create Article' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

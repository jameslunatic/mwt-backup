<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import PhotoInput from '@/components/PhotoInput.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { showToast } from '@/stores/toast';
import { Save, Calendar, FileText, Image, Type, AlignLeft, Trash2 } from 'lucide-vue-next';
import { ref, computed } from 'vue';

const props = defineProps<{
    news: any;
}>();

// Initialize form using props.news (avoid undefined reference to `news`)
const form = useForm({
    title: props.news?.title ?? '',
    slug: props.news?.slug ?? '',
    excerpt: props.news?.excerpt ?? '',
    body: props.news?.body ?? '',
    image: props.news?.image ?? '',
    published_at: props.news?.published_at ? props.news.published_at.substring(0, 16) : '',
    status: props.news?.status ?? 'draft',
});

// Auto-generate slug from title if slug is empty or user is editing title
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

// Preview panel state referenced in template
const showPreview = ref(false);
const previewMode = ref<'edit' | 'view'>('view');

// Computed preview content mirrors current form input
const previewContent = computed(() => ({
    title: form.title,
    excerpt: form.excerpt,
    body: form.body,
    image: form.image || props.news?.image || '',
    status: form.status,
    published_at: form.published_at,
}));
</script>

<template>
    <AppLayout>
        <!-- Page Header (matches Index.vue style) -->
        <div class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div>
                        <nav class="flex mb-2" aria-label="Breadcrumb">
                            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                                <li class="inline-flex items-center">
                                    <Link href="/admin" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">
                                        Dashboard
                                    </Link>
                                </li>
                                <li>
                                    <div class="flex items-center">
                                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <Link href="/admin/news" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">News Management</Link>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex items-center">
                                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-gray-500 dark:text-gray-400">Edit</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit News</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update the article details and content</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <Link
                            href="/admin/news"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                        >
                            Back to News
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Centered container -->
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
        <div :class="['grid gap-6', showPreview ? 'lg:grid-cols-2' : 'lg:grid-cols-1']">
            <!-- Form Section -->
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

                        <!-- Current Image Preview -->
                        <div v-if="props.news.image" class="mb-4">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Image class="inline h-4 w-4 mr-1" />
                                Current Featured Image
                            </label>
                            <div class="relative">
                                <img 
                                    :src="props.news.image" 
                                    :alt="props.news.title"
                                    class="w-full h-48 object-cover rounded-lg border border-gray-200"
                                    @error="(event) => { const target = event.target as HTMLImageElement; if (target) target.src = '/images/logo.png'; }"
                                />
                                <button
                                    type="button"
                                    @click="form.image = ''"
                                    class="absolute top-2 right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors"
                                    title="Remove current image"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Click the X button to remove the current image</p>
                        </div>

                        <!-- Image Upload -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Image class="inline h-4 w-4 mr-1" />
                                {{ props.news.image ? 'Replace Featured Image' : 'Featured Image' }}
                            </label>
                            <PhotoInput
                                v-model="form.image"
                                :label="props.news.image ? 'Replace Image' : 'Featured Image'"
                                placeholder="Enter image URL, upload, or paste from clipboard"
                                :error="form.errors.image"
                                aspect-ratio="16/9"
                                accept="image/png,image/jpeg,image/webp"
                                :required="false"
                                help-text="Recommended size: 1200x675px (16:9 aspect ratio)"
                                @error="(message) => { form.errors.image = message }"
                            />
                            <p v-if="props.news.image" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Upload a new image to replace the current one</p>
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
                        @click="form.put(`/admin/news/${props.news.id}`,{ onSuccess: () => { showToast('Article updated successfully.', 'success'); router.visit('/admin/news'); }, onError: () => showToast('Failed to update article.', 'error') })"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Save class="h-4 w-4" />
                        {{ form.processing ? 'Updating...' : 'Update Article' }}
                    </button>
                </div>
            </div>

            <!-- Preview Section -->
            <div v-if="showPreview" class="space-y-6">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Preview</h2>
                        <div class="flex items-center gap-2">
                            <button
                                @click="previewMode = 'edit'"
                                :class="[
                                    'rounded px-3 py-1 text-xs font-medium transition-colors',
                                    previewMode === 'edit' 
                                        ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' 
                                        : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700'
                                ]"
                            >
                                Edit Mode
                            </button>
                            <button
                                @click="previewMode = 'view'"
                                :class="[
                                    'rounded px-3 py-1 text-xs font-medium transition-colors',
                                    previewMode === 'view' 
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' 
                                        : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700'
                                ]"
                            >
                                View Mode
                            </button>
                        </div>
                    </div>

                    <!-- Preview Content -->
                    <div class="space-y-4">
                        <!-- Status Badge -->
                        <div class="flex items-center justify-between">
                            <span
                                :class="[
                                    'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                    previewContent.status === 'published' 
                                        ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700'
                                        : previewContent.status === 'draft'
                                          ? 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700'
                                          : 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700'
                                ]"
                            >
                                {{ previewContent.status.charAt(0).toUpperCase() + previewContent.status.slice(1) }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ previewContent.published_at }}</span>
                        </div>

                        <!-- Featured Image -->
                        <div v-if="previewContent.image" class="aspect-video overflow-hidden rounded-lg">
                            <img 
                                :src="previewContent.image" 
                                :alt="previewContent.title"
                                class="h-full w-full object-cover"
                                @error="(event) => { const target = event.target as HTMLImageElement; if (target) target.src = '/images/logo.png'; }"
                            />
                        </div>
                        <div v-else class="aspect-video rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center">
                            <Image class="h-12 w-12 text-gray-400" />
                        </div>

                        <!-- Article Title -->
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ previewContent.title }}</h1>

                        <!-- Excerpt -->
                        <p v-if="previewContent.excerpt" class="text-gray-600 dark:text-gray-400">{{ previewContent.excerpt }}</p>

                        <!-- Content -->
                        <div class="prose prose-sm max-w-none dark:prose-invert">
                            <p class="whitespace-pre-wrap text-gray-700 dark:text-gray-300">{{ previewContent.body }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </AppLayout>
</template>

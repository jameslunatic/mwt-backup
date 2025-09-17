<script setup lang="ts">
import CreatableMultiSelect from '@/components/CreatableMultiSelect.vue';
import PageHeader from '@/components/PageHeader.vue';
import PhotoInput from '@/components/PhotoInput.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { showToast } from '@/stores/toast';
import { Link, router, useForm } from '@inertiajs/vue3';
import { Calendar, FileText, Save, Type, Undo2 } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    categories: { id: number; name: string }[];
    tags: { id: number; name: string }[];
}>();

const form = useForm({
    title: '',
    slug: '',
    excerpt: '',
    body: '',
    image: null as File | null,
    published_at: new Date().toISOString().slice(0, 16),
    status: 'draft',
    category_ids: [] as number[],
    category_names: [] as string[],
    tag_ids: [] as number[],
    tag_names: [] as string[],
});

const slugManuallyEdited = ref(false);

function generateSlug(input: string) {
    return (input || '')
        .toString()
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

function updateSlug() {
    // Keep slug in sync with title until user edits slug manually.
    if (!slugManuallyEdited.value || !form.slug || form.slug.trim().length === 0) {
        form.slug = generateSlug(form.title);
    }
}

function onSlugInput() {
    // User is editing slug manually; lock auto-update and normalize input.
    slugManuallyEdited.value = true;
    form.slug = generateSlug(form.slug);
    // If slug cleared, allow auto-generation again.
    if (!form.slug) slugManuallyEdited.value = false;
}

function onSubmit() {
    // Create a new FormData instance
    const formData = new FormData();

    // Define the form fields we want to include
    const formFields = [
        'title',
        'slug',
        'excerpt',
        'body',
        'image',
        'published_at',
        'status',
        'category_ids',
        'category_names',
        'tag_ids',
        'tag_names',
    ];

    // Add only the form fields we want
    formFields.forEach((field) => {
        // Use type assertion to access form fields
        const value = (form as Record<string, any>)[field];

        // Skip undefined values
        if (value === undefined) return;

        // Handle arrays (categories and tags)
        if (Array.isArray(value)) {
            // For arrays, append each item individually
            value.forEach((item) => {
                if (item !== null && item !== undefined) {
                    formData.append(`${field}[]`, item);
                }
            });
        } else if (value !== null) {
            // For files, append directly
            if (value instanceof File) {
                formData.append(field, value);
            } else {
                // For other values, convert to string
                formData.append(field, String(value));
            }
        }
    });

    // Submit the form with the raw FormData
    form.transform(() => formData).post('/admin/news', {
        onSuccess: () => {
            showToast('Article created successfully.', 'success');
            router.visit('/admin/news');
        },
        onError: (errors) => {
            console.error('Form submission error:', errors);
            showToast('Failed to create article. Please check the errors.', 'error');
        },
        // Ensure proper content type for file uploads
        forceFormData: true,
        // Preserve the form state for better UX
        preserveState: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'News', href: '/admin/news' },
            { title: 'Create Article', href: '/admin/news/create' },
        ]"
    >
        <PageHeader title="Create News Article" subtitle="Add a new article to the municipal website">
            <template #actions>
                <Link
                    href="/admin/news"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to News
                </Link>
            </template>
        </PageHeader>

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form class="grid gap-6 lg:grid-cols-3" @submit.prevent="onSubmit" novalidate>
                <!-- Main Column -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Article Details Card -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Article Details</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- Title -->
                            <div class="sm:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <Type class="mr-1 inline h-4 w-4" />
                                    Article Title *
                                </label>
                                <input
                                    v-model="form.title"
                                    type="text"
                                    @input="updateSlug"
                                    placeholder="Enter article title..."
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                                <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                            </div>

                            <!-- Slug -->
                            <div class="sm:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <FileText class="mr-1 inline h-4 w-4" />
                                    URL Slug
                                </label>
                                <input
                                    v-model="form.slug"
                                    type="text"
                                    placeholder="article-url-slug"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    @input="onSlugInput"
                                />
                                <div v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to auto-generate from title.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Article Content</h2>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Content *</label>
                            <RichTextEditor v-model="form.body" :compact="true" placeholder="Write your article content here..." />
                            <div v-if="form.errors.body" class="mt-1 text-sm text-red-600">{{ form.errors.body }}</div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <div class="space-y-6 self-start lg:sticky lg:top-24 lg:col-span-1">
                    <!-- Categories & Tags -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h3 class="mb-4 text-sm font-semibold text-gray-900 dark:text-white">Categories & Tags</h3>
                        <div class="space-y-4">
                            <div>
                                <CreatableMultiSelect
                                    :options="props.categories"
                                    v-model:ids="form.category_ids"
                                    v-model:names="form.category_names"
                                    label="Categories"
                                    color="blue"
                                    placeholder="Search or create category..."
                                />
                                <div v-if="form.errors.category_ids" class="mt-1 text-sm text-red-600">{{ form.errors.category_ids }}</div>
                            </div>
                            <div>
                                <CreatableMultiSelect
                                    :options="props.tags"
                                    v-model:ids="form.tag_ids"
                                    v-model:names="form.tag_names"
                                    label="Tags"
                                    color="purple"
                                    placeholder="Search or create tag..."
                                />
                                <div v-if="form.errors.tag_ids" class="mt-1 text-sm text-red-600">{{ form.errors.tag_ids }}</div>
                            </div>
                        </div>
                    </div>
                    <!-- Publish Settings -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h3 class="mb-4 text-sm font-semibold text-gray-900 dark:text-white">Publish Settings</h3>
                        <div class="space-y-4">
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

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <Calendar class="mr-1 inline h-4 w-4" />
                                    Publish Date
                                </label>
                                <input
                                    v-model="form.published_at"
                                    type="datetime-local"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Image Card -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h3 class="mb-4 text-sm font-semibold text-gray-900 dark:text-white">Featured Image</h3>
                        <div class="space-y-4">
                            <PhotoInput v-model="form.image" />
                            <div v-if="form.errors.image" class="mt-1 text-sm text-red-600">{{ form.errors.image }}</div>
                        </div>
                    </div>

                    <!-- Actions Card -->
                    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex gap-2">
                            <Link
                                href="/admin/news"
                                class="inline-flex w-1/2 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 transition-all hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex w-1/2 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm text-white transition-all hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                            >
                                <Save class="h-4 w-4" />
                                {{ form.processing ? 'Creating...' : 'Create Article' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

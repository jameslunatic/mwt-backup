<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const form = useForm({
    title: '',
    slug: '',
    description: '',
    image: '',
    published_at: '',
    status: 'draft',
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Gallery', href: '/admin/gallery' },
            { title: 'Add Gallery Image', href: '/admin/gallery/create' },
        ]"
    >
        <PageHeader title="Add Gallery Image" subtitle="Add a new image to the site's gallery">
            <template #actions>
                <Link
                    href="/admin/gallery"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Gallery
                </Link>
            </template>
        </PageHeader>
        <form @submit.prevent="form.post('/admin/gallery')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow dark:bg-gray-800">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input
                    v-model="form.title"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    required
                />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input
                    v-model="form.slug"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    required
                />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Description</label>
                <textarea
                    v-model="form.description"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    rows="3"
                ></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Image URL</label>
                <input
                    v-model="form.image"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
                <div v-if="form.errors.image" class="text-sm text-red-600">{{ form.errors.image }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Published At</label>
                <input
                    v-model="form.published_at"
                    type="datetime-local"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
                <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select
                    v-model="form.status"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                >
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Create
                </button>
            </div>
        </form>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const bid = usePage().props.bid as any;
const form = useForm({
    title: bid.title,
    slug: bid.slug,
    description: bid.description,
    file: bid.file,
    published_at: bid.published_at,
    status: bid.status,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Edit Bid</h1>
                <Link href="/admin/bids" class="text-blue-600 hover:underline dark:text-blue-400 dark:hover:text-blue-300">Back to Bids</Link>
            </div>
        </template>
        <form @submit.prevent="form.patch(`/admin/bids/${bid.id}`)" class="mx-auto mt-8 max-w-2xl space-y-6 rounded-lg border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800/50 dark:backdrop-blur-sm">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" required />
                <div v-if="form.errors.title" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                <textarea v-model="form.description" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" rows="3"></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">File URL</label>
                <input v-model="form.file" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" />
                <div v-if="form.errors.file" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.file }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Published At</label>
                <input v-model="form.published_at" type="datetime-local" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" />
                <div v-if="form.errors.published_at" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                <select v-model="form.status" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    Update
                </button>
            </div>
        </form>
    </AppLayout>
</template>

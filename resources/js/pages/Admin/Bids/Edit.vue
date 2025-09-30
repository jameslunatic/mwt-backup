```vue
<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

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
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Bids', href: '/admin/bids' },
            { title: 'Edit Bid', href: `/admin/bids/${bid.id}/edit` },
        ]"
    >
        <PageHeader title="Edit Bid" subtitle="Update details for this bid">
            <template #actions>
                <Link
                    href="/admin/bids"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Bids
                </Link>
            </template>
        </PageHeader>

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form
                @submit.prevent="form.patch(`/admin/bids/${bid.id}`)"
                class="mx-auto mt-4 space-y-6 rounded-lg bg-white p-8 shadow-lg dark:bg-gray-800"
            >
                <!-- Title -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Title</label>
                    <input
                        v-model="form.title"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter bid title"
                        required
                    />
                    <p v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</p>
                </div>

                <!-- Slug -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Slug</label>
                    <input
                        v-model="form.slug"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Unique slug for URL"
                        required
                    />
                    <p v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</p>
                </div>

                <!-- Description -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="4"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter description"
                    ></textarea>
                    <p v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</p>
                </div>

                <!-- File URL -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">File URL</label>
                    <input
                        v-model="form.file"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter file URL"
                    />
                    <p v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</p>
                </div>

                <!-- Published At -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Published At</label>
                    <input
                        v-model="form.published_at"
                        type="datetime-local"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    />
                    <p v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</p>
                </div>

                <!-- Status -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    >
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="awarded">Awarded</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-blue-600 px-6 py-2 font-medium text-white shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:opacity-50"
                    >
                        Update
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

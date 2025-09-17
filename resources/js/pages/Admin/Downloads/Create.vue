<script setup lang="ts">
import CreatableMultiSelect from '@/components/CreatableMultiSelect.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const page = usePage();
const categories = (page.props.categories || []) as { id: number; name: string }[];
const tags = (page.props.tags || []) as { id: number; name: string }[];

const form = useForm({
    title: '',
    slug: '',
    description: '',
    file: '',
    published_at: '',
    status: 'draft',
    // taxonomy fields
    category_ids: [] as number[],
    tag_ids: [] as number[],
    category_names: [] as string[],
    tag_names: [] as string[],
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Downloads', href: '/admin/downloads' },
            { title: 'Add download', href: '/admin/downloads/create' },
        ]"
    >
        <PageHeader title="Add Download" subtitle="Add a new download entry">
            <template #actions>
                <Link
                    href="/admin/downloads"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Downloads
                </Link>
            </template>
        </PageHeader>
        <form @submit.prevent="form.post('/admin/downloads')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow dark:bg-gray-800">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Description</label>
                <textarea
                    v-model="form.description"
                    class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700"
                    rows="3"
                ></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">File URL</label>
                <input v-model="form.file" type="text" class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700" />
                <div v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Published At</label>
                <input
                    v-model="form.published_at"
                    type="datetime-local"
                    class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700"
                />
                <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
            </div>
            <div>
                <CreatableMultiSelect
                    :options="categories"
                    label="Categories"
                    placeholder="Search or create categories..."
                    color="blue"
                    v-model:ids="form.category_ids"
                    v-model:names="form.category_names"
                />
                <div v-if="form.errors.category_ids" class="mt-1 text-sm text-red-600">{{ form.errors.category_ids }}</div>
                <div v-if="form.errors.category_names" class="mt-1 text-sm text-red-600">{{ form.errors.category_names }}</div>
            </div>
            <div>
                <CreatableMultiSelect
                    :options="tags"
                    label="Tags"
                    placeholder="Search or create tags..."
                    color="purple"
                    v-model:ids="form.tag_ids"
                    v-model:names="form.tag_names"
                />
                <div v-if="form.errors.tag_ids" class="mt-1 text-sm text-red-600">{{ form.errors.tag_ids }}</div>
                <div v-if="form.errors.tag_names" class="mt-1 text-sm text-red-600">{{ form.errors.tag_names }}</div>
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

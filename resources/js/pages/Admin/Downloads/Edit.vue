<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import CreatableMultiSelect from '@/components/CreatableMultiSelect.vue';

const page = usePage();
const download = page.props.download as any;
const categories = (page.props.categories || []) as { id: number; name: string }[];
const tags = (page.props.tags || []) as { id: number; name: string }[];

const form = useForm({
    title: download.title,
    slug: download.slug,
    description: download.description,
    file: download.file,
    published_at: download.published_at,
    status: download.status,
    // taxonomy
    category_ids: (download.categories || []).map((c: any) => c.id) as number[],
    tag_ids: (download.tags || []).map((t: any) => t.id) as number[],
    category_names: [] as string[],
    tag_names: [] as string[],
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Download</h1>
                <Link href="/admin/downloads" class="text-blue-600 hover:underline">Back to Downloads</Link>
            </div>
        </template>
        <form @submit.prevent="form.patch(`/admin/downloads/${download.id}`)" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow dark:bg-gray-800">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2 dark:bg-gray-700 dark:border-gray-600" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded border px-3 py-2 dark:bg-gray-700 dark:border-gray-600" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Description</label>
                <textarea v-model="form.description" class="w-full rounded border px-3 py-2 dark:bg-gray-700 dark:border-gray-600" rows="3"></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">File URL</label>
                <input v-model="form.file" type="text" class="w-full rounded border px-3 py-2 dark:bg-gray-700 dark:border-gray-600" />
                <div v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Published At</label>
                <input v-model="form.published_at" type="datetime-local" class="w-full rounded border px-3 py-2 dark:bg-gray-700 dark:border-gray-600" />
                <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2 dark:bg-gray-700 dark:border-gray-600">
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
                <div v-if="form.errors.category_ids" class="text-sm text-red-600 mt-1">{{ form.errors.category_ids }}</div>
                <div v-if="form.errors.category_names" class="text-sm text-red-600 mt-1">{{ form.errors.category_names }}</div>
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
                <div v-if="form.errors.tag_ids" class="text-sm text-red-600 mt-1">{{ form.errors.tag_ids }}</div>
                <div v-if="form.errors.tag_names" class="text-sm text-red-600 mt-1">{{ form.errors.tag_names }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Update
                </button>
            </div>
        </form>
    </AppLayout>
</template>

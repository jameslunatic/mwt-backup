<script setup lang="ts">
import CreatableMultiSelect from '@/components/CreatableMultiSelect.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

interface DownloadFormData {
    title: string;
    slug: string;
    description: string;
    attached_file: File | null;
    file: any;
    published_at: string; // Now a formatted string: YYYY-MM-DDThh:mm
    status: 'draft' | 'published' | 'archived';
    category_ids: number[];
    tag_ids: number[];
    category_names: string[];
    tag_names: string[];
}

const page = usePage();
const download = page.props.download as any;
const categories = (page.props.categories || []) as { id: number; name: string }[];
const tags = (page.props.tags || []) as { id: number; name: string }[];

const hasExistingFile = download.file && download.file.original_name && download.file.path;

// Utility to format ISO date string for datetime-local input
const formatForInput = (isoString: string | null): string => {
    if (!isoString) {
        return '';
    }
    return isoString?.substring(0, 16);
};

const form = useForm({
    title: download.title,
    slug: download.slug,
    description: download.description,
    attached_file: null as File | null,
    file: download.file,
    published_at: formatForInput(download.published_at),
    status: download.status,
    // taxonomy
    category_ids: (download.categories || []).map((c: any) => c.id) as number[],
    tag_ids: (download.tags || []).map((t: any) => t.id) as number[],
    category_names: [] as string[],
    tag_names: [] as string[],
});

const submitForm = () => {
    console.log('Form Data before POST:', form.data());

    form.transform((data) => ({
        ...data,
        _method: 'patch',
    })).post(`/admin/downloads/${download.id}`, {
        onError: (errors) => {
            console.error('Inertia Form Submission Errors:', errors);
        },
        onSuccess: () => {
            console.log('Form submission successful!');
        },
        onFinish: () => {
            console.log('Form submission finished.');
        },
    });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Downloads', href: '/admin/downloads' },
            { title: 'Edit download', href: `/admin/downloads/${download.id}/edit` },
        ]"
    >
        <PageHeader title="Edit Download" subtitle="Update download entry details">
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

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submitForm">
                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Download Details</h1>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-white">Title</label>
                                    <input
                                        v-model="form.title"
                                        type="text"
                                        id="title"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                        required
                                    />
                                    <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                                </div>
                                <div>
                                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-white">Published At</label>
                                    <input
                                        v-model="form.published_at"
                                        type="datetime-local"
                                        id="published_at"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                                </div>
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                                    <select
                                        v-model="form.status"
                                        id="status"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    >
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                    <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                                </div>
                                <div>
                                    <label for="attached_file" class="block text-sm font-medium text-gray-700 dark:text-white">Attached File</label>

                                    <input
                                        type="file"
                                        @input="form.attached_file = ($event.target as HTMLInputElement).files?.[0]"
                                        id="attached_file"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <p v-if="hasExistingFile && !form.attached_file" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        Upload a new file above to replace the current one.
                                    </p>
                                    <div v-if="hasExistingFile && !form.attached_file" class="mt-1 mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        Current File:
                                        <a :href="`/storage/${download.file.path}`" target="_blank" class="text-blue-600 hover:underline">
                                            {{ download.file.original_name }}
                                            ({{ (download.file.size / 1024 / 1024)?.toFixed(2) }} MB)
                                        </a>
                                    </div>
                                    <div v-else-if="form.errors.attached_file" class="mt-1 text-sm text-red-600">{{ form.errors.attached_file }}</div>
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                                <textarea
                                    v-model="form.description"
                                    id="description"
                                    class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    rows="3"
                                ></textarea>
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                            </div>

                            <span class="mx-auto my-10 block h-[1px] w-full max-w-[100%] bg-gray-200 text-center dark:bg-gray-700"></span>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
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
                            </div>

                            <div class="mt-6 flex items-center justify-end space-x-3">
                                <Link
                                    href="/admin/downloads"
                                    class="inline-flex items-center rounded-md border border-transparent bg-gray-300 px-4 py-2 text-xs font-semibold tracking-widest text-gray-700 uppercase transition duration-150 ease-in-out hover:bg-gray-400 focus:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none active:bg-gray-500"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none active:bg-blue-900"
                                >
                                    Update Download
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

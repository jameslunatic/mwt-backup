<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { FileText, Undo2 } from 'lucide-vue-next';

interface TransparencyDoc {
    id: number;
    title: string;
    slug: string;
    description: string;
    file: {
        original_name: string;
        filename: string;
        path: string;
        size: number;
        mime_type: string;
        uploaded_at: string;
    } | null;
    category: string;
    published_at: string;
    status: string;
}

const props = defineProps<{
    transparencyDoc: TransparencyDoc;
}>();

const form = useForm({
    title: props.transparencyDoc.title,
    slug: props.transparencyDoc.slug,
    category: props.transparencyDoc.category,
    description: props.transparencyDoc.description,
    file: null as File | null,
    // Format published_at for datetime-local (YYYY-MM-DDTHH:MM)
    published_at: props.transparencyDoc.published_at ? props.transparencyDoc.published_at.slice(0, 16) : '',
    status: props.transparencyDoc.status,
    _should_replace_file: false,
});

const submitForm = () => {
    form.transform((data) => ({
        ...data,
        _method: 'patch',
    })).post(`/admin/transparencydocs/${props.transparencyDoc.id}`, {
        forceFormData: true,
        onError: (errors) => {
            console.error('Inertia Form Errors:', errors);
        },
        onSuccess: () => {
            console.log('Form submission successful!');
        },
    });
};

const replaceFile = () => {
    form._should_replace_file = true;
    form.file = null;
};

const cancelReplaceFile = () => {
    form._should_replace_file = false;
    form.file = null;
    const fileInput = document.getElementById('file') as HTMLInputElement;
    if (fileInput) fileInput.value = '';
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Transparency Docs', href: '/admin/transparencydocs' },
            { title: 'Edit Document', href: `/admin/transparencydocs/${props.transparencyDoc.id}/edit` },
        ]"
    >
        <PageHeader title="Edit Transparency Document" subtitle="Update document details">
            <template #actions>
                <Link
                    href="/admin/transparencydocs"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Docs
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submitForm">
                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Document Details</h1>

                            <div class="rounded-lg border border-gray-300 p-5 dark:border-gray-700">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="col-span-full">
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

                                    <div class="col-span-full">
                                        <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-white">Slug</label>
                                        <input
                                            v-model="form.slug"
                                            type="text"
                                            id="slug"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300"
                                            required
                                        />
                                        <div v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</div>
                                    </div>

                                    <div>
                                        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-white">Category</label>
                                        <select
                                            v-model="form.category"
                                            id="category"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            required
                                        >
                                            <option value="financialreport">Financial Report</option>
                                            <option value="procurement">Procurement</option>
                                            <option value="projects">Projects</option>
                                            <option value="ordinances">Ordinances</option>
                                            <option value="resolutions">Resolutions</option>
                                        </select>
                                        <div v-if="form.errors.category" class="mt-1 text-sm text-red-600">{{ form.errors.category }}</div>
                                    </div>

                                    <div>
                                        <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-white"
                                            >Published Date</label
                                        >
                                        <input
                                            v-model="form.published_at"
                                            type="datetime-local"
                                            id="published_at"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            required
                                        />
                                        <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 px-5 pb-5">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                    <div class="lg:col-span-2">
                                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                                        <textarea
                                            v-model="form.description"
                                            id="description"
                                            placeholder="Enter a brief description of the document..."
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            rows="5"
                                        ></textarea>
                                        <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                                    </div>

                                    <div>
                                        <div v-if="props.transparencyDoc.file && !form._should_replace_file" class="col-span-full mb-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-white">Current Attached File</label>
                                            <div
                                                class="mt-2 flex items-center justify-between rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm dark:border-gray-600 dark:bg-gray-700"
                                            >
                                                <div class="flex items-center space-x-2">
                                                    <FileText class="h-4 w-4 text-blue-500" />
                                                    <span class="truncate dark:text-white">{{
                                                        props.transparencyDoc.file.original_name || 'Attached File'
                                                    }}</span>
                                                </div>
                                                <button
                                                    type="button"
                                                    @click="replaceFile"
                                                    class="text-xs text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200"
                                                >
                                                    Replace
                                                </button>
                                            </div>
                                        </div>

                                        <div v-if="!props.transparencyDoc.file || form._should_replace_file" class="col-span-full mb-4">
                                            <label for="file" class="block text-sm font-medium text-gray-700 dark:text-white">Document File</label>
                                            <input
                                                @input="form.file = ($event.target as HTMLInputElement).files?.[0] || null"
                                                type="file"
                                                id="file"
                                                class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm file:pr-5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                                :required="!props.transparencyDoc.file"
                                            />
                                            <div v-if="form.errors.file" class="mt-1 text-sm text-red-600">{{ form.errors.file }}</div>
                                            <div v-if="props.transparencyDoc.file && form._should_replace_file" class="mt-2 text-right">
                                                <button
                                                    type="button"
                                                    @click="cancelReplaceFile"
                                                    class="text-xs text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
                                                >
                                                    Cancel File Replacement
                                                </button>
                                            </div>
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
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end space-x-3">
                                <Link
                                    href="/admin/transparencydocs"
                                    class="inline-flex items-center rounded-md border border-transparent bg-gray-300 px-4 py-2 text-xs font-semibold tracking-widest text-gray-700 uppercase transition duration-150 ease-in-out hover:bg-gray-400 focus:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none active:bg-gray-500"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none active:bg-blue-900"
                                >
                                    Update Document
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { FileText, Undo2 } from 'lucide-vue-next';
import { computed, watch } from 'vue';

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
    subcategory: string;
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
    subcategory: props.transparencyDoc.subcategory,
    description: props.transparencyDoc.description,
    file: null as File | null,
    published_at: props.transparencyDoc.published_at ? props.transparencyDoc.published_at.slice(0, 16) : '',
    status: props.transparencyDoc.status,
    _should_replace_file: false,
});

// Category options and subcategory mapping
const categoryOptions = [
    { label: 'Transparency Seal', value: 'transparency' },
    { label: "Citizen's Charter", value: 'citizencharter' },
    { label: 'Certificate of Registration', value: 'registration' },
    { label: 'Safety Seal', value: 'safety' },
];

const subcategoryMap: Record<string, { label: string; value: string }[]> = {
    transparency: [
        { label: 'Financial Report', value: 'financial_report' },
        { label: 'Procurement', value: 'procurement' },
        { label: 'Projects', value: 'projects' },
        { label: 'Ordinances', value: 'ordinances' },
        { label: 'Resolutions', value: 'resolutions' },
    ],
    citizencharter: [
        { label: 'Service Standards', value: 'service_standards' },
        { label: 'Step-by-Step Guide', value: 'step-by-step_guide' },
        { label: 'Forms', value: 'forms' },
        { label: 'Policies', value: 'policies' },
    ],
    registration: [
        { label: 'Business Registration', value: 'business_registration' },
        { label: 'Requirements', value: 'requirements' },
        { label: 'Fees & Taxes', value: 'fees_taxes' },
        { label: 'Procedures', value: 'procedures' },
        { label: 'Renewal', value: 'renewal' },
    ],
    safety: [
        { label: 'Safety Protocols', value: 'safety_protocols' },
        { label: 'Certification', value: 'certification' },
        { label: 'Inspection', value: 'inspection' },
        { label: 'Training', value: 'training' },
        { label: 'Compliance', value: 'compliance' },
    ],
};

const availableSubcategories = computed(() => {
    return subcategoryMap[form.category] || [];
});

watch(
    () => form.category,
    (newVal, oldVal) => {
        // Only reset subcategory if category changes and it's not the initial load matching current doc
        // Actually for edit, if user changes category manually, we must reset subcategory.
        // We can simply check if the new category is different from the prop's category, or just always reset if it changes from what's in the form.
        // A simple way is: if newVal !== oldVal (which it is), reset subcategory.
        // BUT we need to avoid resetting it on initial mount if we were just setting it up.
        // Since we initialize form with prop values, this watch will only trigger on user interaction thereafter.
        if (newVal !== props.transparencyDoc.category) {
            form.subcategory = '';
        } else {
            // If they switched back to original category, we could restore original subcategory?
            // Or just let them pick. Let's just restore if matches prop, otherwise empty.
            form.subcategory = props.transparencyDoc.subcategory;
        }
    },
);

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

const MAX_BASE_LENGTH = 40;

const fileBase = computed(() => {
    const file = props.transparencyDoc.file;
    if (!file || !file.original_name) return 'Attached File';
    const name = file.original_name;
    const dot = name.lastIndexOf('.');
    const base = dot !== -1 ? name.slice(0, dot) : name;
    return base.length > MAX_BASE_LENGTH ? base.slice(0, MAX_BASE_LENGTH - 1) + '…' : base;
});

const fileExt = computed(() => {
    const file = props.transparencyDoc.file;
    if (!file || !file.original_name) return '';
    const dot = file.original_name.lastIndexOf('.');
    return dot !== -1 ? file.original_name.slice(dot) : '';
});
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
                                            <option v-for="option in categoryOptions" :key="option.value" :value="option.value">
                                                {{ option.label }}
                                            </option>
                                        </select>
                                        <div v-if="form.errors.category" class="mt-1 text-sm text-red-600">{{ form.errors.category }}</div>
                                    </div>

                                    <div>
                                        <label for="subcategory" class="block text-sm font-medium text-gray-700 dark:text-white">Subcategory</label>
                                        <select
                                            v-model="form.subcategory"
                                            id="subcategory"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            :disabled="!form.category"
                                            required
                                        >
                                            <option value="" disabled>Select a subcategory</option>
                                            <option v-for="option in availableSubcategories" :key="option.value" :value="option.value">
                                                {{ option.label }}
                                            </option>
                                        </select>
                                        <div v-if="form.errors.subcategory" class="mt-1 text-sm text-red-600">{{ form.errors.subcategory }}</div>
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

                            <div class="mt-6 pb-5">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                    <div class="lg:col-span-2">
                                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                                        <textarea
                                            v-model="form.description"
                                            id="description"
                                            placeholder="Enter a brief description of the document..."
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            rows="6"
                                        ></textarea>
                                        <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                                    </div>

                                    <div>
                                        <div v-if="props.transparencyDoc.file && !form._should_replace_file" class="col-span-full mb-1">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-white">Current Attached File</label>
                                            <div
                                                class="mt-2 flex w-full items-center overflow-hidden rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm dark:border-gray-600 dark:bg-gray-700"
                                            >
                                                <div class="flex min-w-0 items-center space-x-2">
                                                    <FileText class="h-4 w-4 text-blue-500" />
                                                    <span class="truncate dark:text-white">{{ fileBase }}</span>
                                                    <span v-if="fileExt" class="ml-1 text-xs text-gray-500 dark:text-gray-300">{{ fileExt }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2 mr-2 text-right">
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
                                                    class="mr-2 text-xs text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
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

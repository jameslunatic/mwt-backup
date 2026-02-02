<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';
import { computed, watch } from 'vue';

const form = useForm({
    title: '',
    slug: '',
    category: '',
    subcategory: '',
    description: '',
    file: null as File | null,
    published_at: '',
    status: 'draft',
});

// Category to Subcategory Mapping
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

// Reset subcategory when category changes
watch(
    () => form.category,
    () => {
        form.subcategory = '';
    },
);

const slugify = (text: string) => {
    return text
        .toString()
        .toLowerCase()
        .replace(/\s+/g, '-') // Replace spaces with -
        .replace(/[^\w\-]+/g, '') // Remove all non-word chars
        .replace(/\-\-+/g, '-') // Replace multiple - with single -
        .replace(/^-+/, '') // Trim - from start of text
        .replace(/-+$/, ''); // Trim - from end of text
};

// Auto-generate slug from title
watch(
    () => form.title,
    (newTitle) => {
        form.slug = slugify(newTitle);
    },
);

const submit = () => {
    form.post('/admin/transparencydocs', {
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Transparency Docs', href: '/admin/transparencydocs' },
            { title: 'Create Document', href: '/admin/transparencydocs/create' },
        ]"
    >
        <PageHeader title="Add New Transparency Document" subtitle="Upload and manage transparency documents">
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
                        <form @submit.prevent="submit">
                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Document Details</h1>

                            <div class="rounded-lg border border-gray-300 p-5 dark:border-gray-700">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="col-span-full">
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Title</label>
                                        <input
                                            v-model="form.title"
                                            type="text"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            required
                                        />
                                        <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
                                    </div>

                                    <div class="col-span-full">
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Slug</label>
                                        <input
                                            v-model="form.slug"
                                            type="text"
                                            class="w-full rounded border bg-gray-100 px-3 py-2 text-gray-500 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300"
                                            required
                                        />
                                        <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Category</label>
                                        <select
                                            v-model="form.category"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            required
                                        >
                                            <option value="" disabled>Select a category</option>
                                            <option v-for="option in categoryOptions" :key="option.value" :value="option.value">
                                                {{ option.label }}
                                            </option>
                                        </select>
                                        <div v-if="form.errors.category" class="text-sm text-red-600">{{ form.errors.category }}</div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Subcategory</label>
                                        <select
                                            v-model="form.subcategory"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            :disabled="!form.category"
                                            required
                                        >
                                            <option value="" disabled>Select a subcategory</option>
                                            <option v-for="option in availableSubcategories" :key="option.value" :value="option.value">
                                                {{ option.label }}
                                            </option>
                                        </select>
                                        <div v-if="form.errors.subcategory" class="text-sm text-red-600">{{ form.errors.subcategory }}</div>
                                    </div>

                                    <div class="col-span-full">
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Description</label>
                                        <textarea
                                            v-model="form.description"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            rows="3"
                                        ></textarea>
                                        <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">File</label>
                                        <input
                                            @change="form.file = ($event.target as HTMLInputElement).files?.[0] || null"
                                            type="file"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            required
                                        />
                                        <div v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Published At</label>
                                        <input
                                            v-model="form.published_at"
                                            type="datetime-local"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            required
                                        />
                                        <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block font-semibold text-gray-700 dark:text-gray-300">Status</label>
                                        <select
                                            v-model="form.status"
                                            class="w-full rounded border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            required
                                        >
                                            <option value="draft">Draft</option>
                                            <option value="published">Published</option>
                                            <option value="archived">Archived</option>
                                        </select>
                                        <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3 text-center">
                                <Link href="/admin/transparencydocs" class="rounded bg-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-400">
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                                >
                                    Create Document
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';
import { AlertCircle, Download, Eye, File as FileIcon, Plus, Search, SquarePen, Trash2, X } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    transparencyDocs: any;
    publishedYears: number[];
    filters: any;
}>();

// Initial values for filters
const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'all');
const categoryFilter = ref(props.filters.category || 'all');
const subcategoryFilter = ref(props.filters.subcategory || 'all');
const yearFilter = ref(props.filters.year || 'all');

const showDeleteModal = ref(false);
const docToDelete = ref<any>(null);

// Category Options for Filter
const categoryOptions = [
    { label: 'Category: All', value: 'all' },
    { label: 'Transparency Seal', value: 'transparency' },
    { label: "Citizen's Charter", value: 'citizencharter' },
    { label: 'Certificate of Registration', value: 'registration' },
    { label: 'Safety Seal', value: 'safety' },
];

// Subcategory Map for Filter (Reactive Options)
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

// Computed property for available subcategories in filter
const availableSubcategoriesForFilter = computed(() => {
    // If no specific category is selected (or 'all' is selected), we could show all subcategories
    // OR disable the subcategory filter.
    // Let's allow specific subcategory filtering only when a category is selected for better UX,
    // or flatten all of them into one list if 'all' is selected.
    // For simplicity and clarity, let's only populate when a category is selected.
    if (categoryFilter.value && categoryFilter.value !== 'all') {
        return subcategoryMap[categoryFilter.value] || [];
    }
    return [];
});

// Watch category filter to reset subcategory filter
watch(categoryFilter, (newVal) => {
    if (newVal === 'all') {
        subcategoryFilter.value = 'all';
    } else {
        // If the current subcategory doesn't belong to the new category, reset it.
        const relevantSubcats = subcategoryMap[newVal]?.map((s) => s.value) || [];
        if (!relevantSubcats.includes(subcategoryFilter.value) && subcategoryFilter.value !== 'all') {
            subcategoryFilter.value = 'all';
        }
    }
});

const statusColors: Record<string, string> = {
    published: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    draft: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    archived: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
};

const formatDate = (dateString: string): string => {
    if (!dateString) return 'N/A';
    try {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    } catch (e) {
        return 'Invalid Date';
    }
};

const getFileSize = (bytes: number | null): string => {
    if (bytes === null || bytes === 0) return 'N/A';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const applyFilters = debounce(() => {
    router.get(
        '/admin/transparencydocs',
        {
            search: search.value || undefined,
            status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
            category: categoryFilter.value !== 'all' ? categoryFilter.value : undefined,
            subcategory: subcategoryFilter.value !== 'all' ? subcategoryFilter.value : undefined,
            year: yearFilter.value !== 'all' ? yearFilter.value : undefined,
        },
        { preserveState: true, replace: true },
    );
}, 300);

watch([search, statusFilter, categoryFilter, subcategoryFilter, yearFilter], applyFilters);

const confirmDelete = (doc: any) => {
    docToDelete.value = doc;
    showDeleteModal.value = true;
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    docToDelete.value = null;
};

const handleDelete = () => {
    if (docToDelete.value) {
        router.delete(`/admin/transparencydocs/${docToDelete.value.id}`, {
            onSuccess: () => {
                cancelDelete();
            },
            onError: (errors) => {
                console.error('Deletion error:', errors);
                cancelDelete();
            },
        });
    }
};

// Helper to get readable label for subcategory
const getSubcategoryLabel = (cat: string, sub: string) => {
    if (!cat || !sub) return sub || '-';
    // If we have a map for this category
    const map = subcategoryMap[cat];
    if (map) {
        const found = map.find((item) => item.value === sub);
        if (found) return found.label;
    }
    // Fallback: try search in all maps if cat is unknown or not match (unlikely in index loop)
    // Actually, in the table loop, we know the doc's category.
    return sub;
};

// Helper for category label
const getCategoryLabel = (cat: string) => {
    const found = categoryOptions.find((c) => c.value === cat);
    return found ? found.label.replace('Category: ', '') : cat;
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Transparency Docs', href: '/admin/transparencydocs' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Transparency Documents</h1>
                <p class="text-white">Manage all transparency documents</p>
            </div>
            <Link
                href="/admin/transparencydocs/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Document
            </Link>
        </div>

        <div class="mt-1 overflow-x-auto py-5">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:border-gray-700 dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <div class="mb-4 flex flex-wrap gap-4">
                            <div class="relative max-w-md flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <Search class="h-5 w-5 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="search"
                                    placeholder="Search by title or description..."
                                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-11 leading-5 text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>

                            <!-- Category Filter -->
                            <select
                                v-model="categoryFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option v-for="option in categoryOptions" :key="option.value" :value="option.value">
                                    {{ option.label }}
                                </option>
                            </select>

                            <!-- Subcategory Filter (Dependent) -->
                            <select
                                v-model="subcategoryFilter"
                                :disabled="categoryFilter === 'all'"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none disabled:bg-gray-100 disabled:text-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Subcategory: All</option>
                                <option v-for="option in availableSubcategoriesForFilter" :key="option.value" :value="option.value">
                                    {{ option.label }}
                                </option>
                            </select>

                            <select
                                v-model="statusFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Status: All</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>

                            <select
                                v-model="yearFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Year: All</option>
                                <option v-for="year in publishedYears" :key="year" :value="year">{{ year }}</option>
                            </select>
                        </div>

                        <div class="overflow-x-auto rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 rounded-lg dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Title
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            File Attached
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Category & Subcategory
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Published Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr v-if="props.transparencyDocs.data.length === 0">
                                        <td colspan="6" class="p-12 text-center text-gray-500 dark:text-gray-400">
                                            No documents found matching your criteria.
                                        </td>
                                    </tr>
                                    <tr v-for="doc in props.transparencyDocs.data" :key="doc.id">
                                        <td class="toggle py-4 pr-3 pl-4 text-sm font-medium whitespace-nowrap text-gray-900 sm:pl-6 dark:text-white">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ doc.title }}</div>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            <div v-if="doc.file && doc.file.original_name" class="flex items-center space-x-2">
                                                <FileIcon class="h-4 w-4 flex-shrink-0 text-blue-500" />
                                                <div class="flex flex-col">
                                                    <span class="max-w-[150px] truncate font-medium text-gray-900 dark:text-white">{{
                                                        doc.file.original_name
                                                    }}</span>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ getFileSize(doc.file.size) }}</span>
                                                </div>
                                                <a
                                                    :href="`/storage/${doc.file.path}`"
                                                    target="_blank"
                                                    class="text-blue-500 hover:text-blue-700"
                                                    title="Download File"
                                                >
                                                    <Download class="h-4 w-4" />
                                                </a>
                                            </div>
                                            <span v-else class="text-red-500">No File</span>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-gray-900 dark:text-white">{{ getCategoryLabel(doc.category) }}</span>
                                                <span class="text-xs text-gray-500">{{ getSubcategoryLabel(doc.category, doc.subcategory) }}</span>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex items-center rounded-full px-3 py-0.5 text-xs font-medium',
                                                    statusColors[doc.status] || 'bg-gray-100 text-gray-800',
                                                ]"
                                            >
                                                {{ doc.status }}
                                            </span>
                                        </td>
                                        <td class="py-4 pl-8 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            {{ formatDate(doc.published_at) }}
                                        </td>
                                        <td class="py-4 pr-4 pl-3 text-center text-sm font-medium whitespace-nowrap sm:pr-6">
                                            <div class="flex justify-center space-x-2">
                                                <Link
                                                    :href="`/admin/transparencydocs/${doc.id}`"
                                                    class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-blue-600 dark:hover:bg-gray-700"
                                                    title="View"
                                                >
                                                    <Eye class="h-5 w-5" />
                                                </Link>
                                                <Link
                                                    :href="`/admin/transparencydocs/${doc.id}/edit`"
                                                    class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-yellow-600 dark:hover:bg-gray-700"
                                                    title="Edit"
                                                >
                                                    <SquarePen class="h-5 w-5" />
                                                </Link>
                                                <button
                                                    @click="confirmDelete(doc)"
                                                    class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-red-600 dark:hover:bg-gray-700"
                                                    title="Delete"
                                                >
                                                    <Trash2 class="h-5 w-5" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4" v-if="props.transparencyDocs.links">
                            <Pagination :links="props.transparencyDocs" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="showDeleteModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/50">
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="w-full max-w-lg transform overflow-hidden rounded-2xl bg-white p-6 shadow-xl transition-all dark:bg-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Confirm Deletion</h3>
                        <button @click="cancelDelete" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                            <X class="h-6 w-6" />
                        </button>
                    </div>

                    <div class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-600">
                        <div class="flex items-start space-x-4">
                            <AlertCircle class="mt-1 h-6 w-6 flex-shrink-0 text-red-500" />
                            <div>
                                <p class="text-sm text-gray-700 dark:text-gray-300">
                                    Are you sure you want to permanently delete the document:
                                    <span class="font-semibold italic">"{{ docToDelete?.title }}"</span>?
                                </p>
                                <p class="mt-2 text-sm text-red-500">
                                    This action cannot be undone and will also delete the associated file from storage.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button
                            @click="cancelDelete"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-600"
                        >
                            Cancel
                        </button>
                        <button
                            @click="handleDelete"
                            class="inline-flex items-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:outline-none"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

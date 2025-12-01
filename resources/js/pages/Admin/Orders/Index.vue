<script setup lang="ts">
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';
import { AlertCircle, Download, Eye, File as FileIcon, Plus, Search, SquarePen, Trash2, X } from 'lucide-vue-next';
import { ref, watch } from 'vue';

// Type inference from usePage().props
const props = usePage().props as any;

const orders = props.orders;
const publishedYears = props.publishedYears; // Array of unique years
const currentFilters = props.filters; // Current filters applied

// Local state for search and filters
const search = ref(currentFilters.search || '');
const statusFilter = ref(currentFilters.status || 'all');
const categoryFilter = ref(currentFilters.category || 'all');
const yearFilter = ref(currentFilters.year || 'all');

// Delete Modal State
const showDeleteModal = ref(false);
const orderToDelete = ref<any>(null);

// Status color map
const statusColors: Record<string, string> = {
    published: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    draft: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    archived: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
};

// Function to format the date using native JS (eliminating moment dependency)
const formatDate = (dateString: string): string => {
    if (!dateString) return 'N/A';
    try {
        // Use Intl.DateTimeFormat for robust, native date formatting
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    } catch (e) {
        return 'Invalid Date';
    }
};

// Function to handle filtering and sorting (Server-side filtering via Inertia)
const applyFilters = debounce(() => {
    // Preserve scroll position when applying filters
    router.get(
        '/admin/orders',
        {
            search: search.value || undefined,
            status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
            category: categoryFilter.value !== 'all' ? categoryFilter.value : undefined,
            year: yearFilter.value !== 'all' ? yearFilter.value : undefined,
        },
        // preserveState: true keeps the local component state (like scroll position).
        // replace: true prevents filter changes from polluting browser history.
        { preserveState: true, replace: true },
    );
}, 300);

// Watchers for filter and search changes. These trigger the server-side filtering.
watch([search, statusFilter, categoryFilter, yearFilter], applyFilters);

// Deletion logic
const confirmDelete = (order: any) => {
    orderToDelete.value = order;
    showDeleteModal.value = true;
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    orderToDelete.value = null;
};

const handleDelete = () => {
    if (orderToDelete.value) {
        // Use the formatted_title for the delete confirmation
        router.delete(`/admin/orders/${orderToDelete.value.id}`, {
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

const getFileSize = (bytes: number | null): string => {
    if (bytes === null || bytes === 0) return 'N/A';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Orders', href: '/admin/orders' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Administrative and Executive Management</h1>
                <p class="text-white">Manage all administrative and executive orders</p>
            </div>
            <Link
                href="/admin/orders/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Order
            </Link>
        </div>

        <div class="mt-1 overflow-x-auto py-5">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:border-gray-700 dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <!-- Filters -->
                        <div class="mb-4 flex flex-wrap gap-4">
                            <!-- Search Bar -->
                            <div class="relative max-w-md flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <Search class="h-5 w-5 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="search"
                                    placeholder="Search by order number or description..."
                                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-11 leading-5 text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>
                            <!-- Category Filter -->
                            <select
                                v-model="categoryFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Category: All</option>
                                <option value="administrative">Administrative</option>
                                <option value="executive">Executive</option>
                            </select>

                            <!-- Status Filter -->
                            <select
                                v-model="statusFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Status: All</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>

                            <!-- Year Filter -->
                            <select
                                v-model="yearFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Year: All</option>
                                <option v-for="year in publishedYears" :key="year" :value="year">{{ year }}</option>
                            </select>
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 rounded-lg dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Title & Order No.
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            File Attached
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Category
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
                                    <tr v-if="orders.data.length === 0">
                                        <td colspan="6" class="p-12 text-center text-gray-500 dark:text-gray-400">
                                            No orders found matching your criteria.
                                        </td>
                                    </tr>
                                    <tr v-for="order in orders.data" :key="order.id">
                                        <td class="py-4 pr-3 pl-4 text-sm font-medium whitespace-nowrap text-gray-900 sm:pl-6 dark:text-white">
                                            <!-- Display the short, formatted title (e.g., AO No. 2025-001) -->
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ order.formatted_title }}</div>
                                            <!-- Display the description (or original title if description is missing) -->
                                            <div class="max-w-[250px] truncate text-xs text-gray-500">{{ order.description || order.title }}</div>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            <div v-if="order.file && order.file.original_name" class="flex items-center space-x-2">
                                                <FileIcon class="h-4 w-4 flex-shrink-0 text-blue-500" />
                                                <div class="flex flex-col">
                                                    <span class="max-w-[150px] truncate font-medium text-gray-900 dark:text-white">{{
                                                        order.file.original_name
                                                    }}</span>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ getFileSize(order.file.size) }}</span>
                                                </div>
                                                <!-- Action to download the file -->
                                                <a
                                                    :href="`/storage/${order.file.path}`"
                                                    target="_blank"
                                                    class="text-blue-500 hover:text-blue-700"
                                                    title="Download File"
                                                >
                                                    <Download class="h-4 w-4" />
                                                </a>
                                            </div>
                                            <span v-else class="text-red-500">No File</span>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-500 capitalize dark:text-gray-400">
                                            {{ order.category }}
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex items-center rounded-full px-3 py-0.5 text-xs font-medium',
                                                    statusColors[order.status],
                                                ]"
                                            >
                                                {{ order.status }}
                                            </span>
                                        </td>
                                        <td class="py-4 pl-8 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                            {{ formatDate(order.published_at) }}
                                        </td>
                                        <td class="py-4 pr-4 pl-3 text-center text-sm font-medium whitespace-nowrap sm:pr-6">
                                            <div class="flex justify-center space-x-2">
                                                <!-- View Action (Icon Button) -->
                                                <Link
                                                    :href="`/admin/orders/${order.id}`"
                                                    class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-blue-600 dark:hover:bg-gray-700"
                                                    title="View"
                                                >
                                                    <Eye class="h-5 w-5" />
                                                </Link>

                                                <!-- Edit Action (Icon Button) -->
                                                <Link
                                                    :href="`/admin/orders/${order.id}/edit`"
                                                    class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-yellow-600 dark:hover:bg-gray-700"
                                                    title="Edit"
                                                >
                                                    <SquarePen class="h-5 w-5" />
                                                </Link>

                                                <!-- Delete Action (Icon Button) -->
                                                <button
                                                    @click="confirmDelete(order)"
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

                        <!-- Pagination -->
                        <!-- <Pagination :links="orders.links" :total="orders.total" class="mt-4" /> -->
                        <div class="mt-4" v-if="orders.links">
                            <Pagination :links="orders" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal (updated text to use formatted_title) -->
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
                                    Are you sure you want to permanently delete the order:
                                    <span class="font-semibold italic">"{{ orderToDelete?.formatted_title }}"</span>?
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

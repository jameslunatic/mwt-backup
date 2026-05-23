<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Barangays', href: '/admin/barangays' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Barangays Management</h1>
                <p class="text-white">Manage all barangays</p>
            </div>
            <Link
                href="/admin/barangays/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Barangay
            </Link>
        </div>

        <div class="mt-1 overflow-x-auto py-5">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:border-gray-700 dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <!-- Added Filter Layout matching Pages Index -->
                        <div class="mb-4 flex flex-wrap gap-4">
                            <!-- Search Bar -->
                            <div class="relative max-w-md flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <Search class="h-5 w-5 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="search"
                                    placeholder="Search by barangay name..."
                                    class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-11 leading-5 text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                />
                            </div>

                            <!-- Status Filter -->
                            <select
                                v-model="statusFilter"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="all">Status: All</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Barangay Name
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Contact
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Population
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-200">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr v-if="props.barangays.data.length === 0">
                                        <td colspan="5" class="p-12 text-center text-gray-500 dark:text-gray-400">
                                            No barangays found matching your criteria.
                                        </td>
                                    </tr>
                                    <tr v-for="barangay in barangays.data" :key="barangay.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-200">
                                                {{ barangay.name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ barangay.address }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-gray-200">
                                                {{ barangay.contact_number || 'N/A' }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ barangay.email || 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-gray-200">
                                                {{ barangay.population || 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex rounded-full px-2 text-xs leading-5 font-semibold',
                                                    barangay.is_active
                                                        ? 'bg-green-100 text-green-800' + ' dark:bg-green-800 dark:text-green-300'
                                                        : 'bg-red-100 text-red-800' + ' dark:bg-red-800 dark:text-red-300',
                                                ]"
                                            >
                                                {{ barangay.is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                            <Link
                                                :href="route('admin.barangays.show', barangay.id)"
                                                class="mr-3 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                            >
                                                View
                                            </Link>
                                            <Link
                                                :href="route('admin.barangays.edit', barangay.id)"
                                                class="mr-3 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                            >
                                                Edit
                                            </Link>
                                            <button
                                                @click="deleteBarangay(barangay.id)"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <Pagination :links="barangays" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import debounce from 'lodash/debounce'; // Added lodash debounce import
import { Plus, Search } from 'lucide-vue-next'; // Added Search icon import
import { defineProps, ref, watch } from 'vue'; // Added ref and watch imports

const props = defineProps({
    barangays: {
        type: Object,
        required: true,
    },
    filters: {
        // Added filters prop to accept backend parameters
        type: Object,
        default: () => ({}),
    },
});

// Setup local filter tracking references
const search = ref(props.filters.search || '');
const statusFilter = ref(
    props.filters.status === null || props.filters.status === undefined || props.filters.status === '' ? 'all' : props.filters.status,
);

// Apply filter query function via Inertia router
const applyFilters = debounce(() => {
    router.get(
        '/admin/barangays',
        {
            search: search.value || undefined,
            status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
        },
        { preserveState: true, replace: true },
    );
}, 300);

// Watchers checking for text modifications to instantly trigger query pipeline
watch([search, statusFilter], applyFilters);

const deleteBarangay = (id) => {
    if (confirm('Are you sure you want to delete this barangay?')) {
        router.delete(route('admin.barangays.destroy', id));
    }
};
</script>

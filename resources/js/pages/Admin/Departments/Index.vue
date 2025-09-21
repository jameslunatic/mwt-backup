<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Building2, Edit, Eye, Filter, Mail, MapPin, Phone, Plus, Search, Trash2, User, Users } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Department {
    id: number;
    name: string;
    head?: string;
    description?: string;
    status: string;
    logo?: string;
    contact_info?: {
        phone?: string;
        email?: string;
        address?: string;
    };
}

interface DepartmentsResponse {
    data: Department[];
    links?: any[];
}

const departments = usePage().props.departments as DepartmentsResponse;
const search = ref('');
const statusFilter = ref('all');
const showDeleteModal = ref(false);
const departmentToDelete = ref<Department | null>(null);

const confirmDelete = (department: Department) => {
    departmentToDelete.value = department;
    showDeleteModal.value = true;
};

const deleteDepartment = () => {
    if (departmentToDelete.value) {
        router.delete(`/admin/departments/${departmentToDelete.value.id}`, {
            onSuccess: () => {
                // Remove deleted department from local state
                departments.data = departments.data.filter(
                    (dept: Department) => dept.id !== departmentToDelete.value?.id
                );

                showDeleteModal.value = false;
                departmentToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                departmentToDelete.value = null;
            },
        });
    }
};


const cancelDelete = () => {
    showDeleteModal.value = false;
    departmentToDelete.value = null;
};

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Department Management', href: '#' },
];

// Filter departments
const filteredDepartments = computed(() => {
    let filtered = departments.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter(
            (dept: Department) =>
                dept.name.toLowerCase().includes(search.value.toLowerCase()) ||
                dept.head?.toLowerCase().includes(search.value.toLowerCase()) ||
                dept.description?.toLowerCase().includes(search.value.toLowerCase()),
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((dept: Department) => dept.status === statusFilter.value);
    }

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = departments.data?.length || 0;
    const active = departments.data?.filter((dept: Department) => dept.status === 'active').length || 0;
    const inactive = departments.data?.filter((dept: Department) => dept.status === 'inactive').length || 0;

    return { total, active, inactive };
});

function getStatusColor(status: string) {
    switch (status?.toLowerCase()) {
        case 'active':
            return 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700';
        case 'inactive':
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
    }
}

function cleanLabel(label: string): string {
    const text = label
        .replace(/&laquo;|«/gi, 'Previous')
        .replace(/&raquo;|»/gi, 'Next')
        .replace(/<[^>]*>/g, '')
        .replace(/\b(Previous|Next)\b.*\b\1\b/i, '$1')
        .trim();
    return text;
}
</script>

<!-- Previous imports and script setup remain the same until the template section -->

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Departments', href: '/admin/departments' },
        ]"
    >
        <!-- Header Section -->
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Departments</h1>
                <p class="text-white">Manage all departments and status activity</p>
            </div>
            <Link
                href="/admin/departments/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Department
            </Link>
        </div>

        <!-- Stats Overview -->
        <div class="mb-6 grid gap-4 md:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Building2 class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Departments</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.total }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <Users class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.active }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-gray-100 p-2 dark:bg-gray-700">
                        <User class="h-5 w-5 text-gray-600 dark:text-gray-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Inactive</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.inactive }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Bar -->
        <div class="mb-6 flex flex-col gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:flex-row md:items-center md:justify-between dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center gap-4">
                <div class="relative flex-1 md:max-w-sm">
                    <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search departments..."
                        class="w-full rounded-lg border border-gray-300 bg-white py-2 pr-4 pl-10 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    />
                </div>
                <div class="flex items-center gap-2">
                    <Filter class="h-4 w-4 text-gray-400" />
                    <select
                        v-model="statusFilter"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    >
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Departments Grid -->
        <div class="space-y-4">
            <template v-if="filteredDepartments.length === 0">
                <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 py-12 dark:border-gray-600 dark:bg-gray-800">
                    <Building2 class="mb-4 h-12 w-12 text-gray-400" />
                    <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No departments found</h3>
                    <p class="mb-4 text-center text-gray-600 dark:text-gray-400">
                        {{
                            search || statusFilter !== 'all'
                                ? 'Try adjusting your search or filters.'
                                : 'Get started by creating your first department.'
                        }}
                    </p>
                    <Link
                        href="/admin/departments/create"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Plus class="h-4 w-4" />
                        Create First Department
                    </Link>
                </div>
            </template>

            <template v-else>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="department in filteredDepartments"
                        :key="department.id"
                        class="group relative rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition-all hover:border-blue-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-blue-600"
                    >
                        <!-- Department Header -->
                        <div class="mb-4 flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <!-- Department Logo -->
                                <div class="h-12 w-12 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                                    <img v-if="department.logo_url" :src="department.logo_url" :alt="department.name + ' logo'" class="h-12 w-12 rounded-full object-cover">
                                    <div v-else class="flex h-full w-full items-center justify-center">
                                        <Building2 class="h-6 w-6 text-gray-400" />
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ department.name }}</h3>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span
                                            :class="[
                                                'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                                getStatusColor(department.status),
                                            ]"
                                        >
                                            {{ department.status?.charAt(0).toUpperCase() + department.status?.slice(1) || 'Unknown' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Department Details -->
                        <div class="space-y-3">
                            
                            <!-- Department Description -->
                            <div v-if="department.description" class="text-sm text-gray-600 dark:text-gray-400">
                                <p class="line-clamp-3">{{ department.description }}</p>
                            </div>

                            <!-- Contact Information -->
                            <div v-if="department.contact_info" class="space-y-2 pt-2">
                                <div v-if="department.contact_info.phone" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <Phone class="h-4 w-4 flex-shrink-0" />
                                    <a :href="`tel:${department.contact_info.phone}`" class="truncate hover:text-blue-600 dark:hover:text-blue-400">
                                        {{ department.contact_info.phone }}
                                    </a>
                                </div>
                                <div v-if="department.contact_info.email" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <Mail class="h-4 w-4 flex-shrink-0" />
                                    <a :href="`mailto:${department.contact_info.email}`" class="truncate hover:text-blue-600 dark:hover:text-blue-400">
                                        {{ department.contact_info.email }}
                                    </a>
                                </div>
                                <div v-if="department.contact_info.address" class="flex items-start gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <MapPin class="h-4 w-4 flex-shrink-0 mt-0.5" />
                                    <span class="line-clamp-2">{{ department.contact_info.address }}</span>
                                </div>
                            </div>

                            <!-- Additional Department Information -->
                            <div v-if="department.additional_info" class="space-y-2 pt-2">
                                <div v-if="department.additional_info.employees_count" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <Users class="h-4 w-4 flex-shrink-0" />
                                    <span>{{ department.additional_info.employees_count }} employees</span>
                                </div>
                                <div v-if="department.additional_info.budget" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-medium">Budget:</span>
                                    <span>{{ department.additional_info.budget }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-4 flex items-center gap-2 border-t border-gray-100 pt-3 dark:border-gray-600">
                            <Link
                                :href="`/admin/departments/${department.id}`"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/20"
                            >
                                <Eye class="h-3 w-3" />
                                View
                            </Link>
                            <Link
                                :href="`/admin/departments/${department.id}/edit`"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-gray-600 transition-colors hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-600"
                            >
                                <Edit class="h-3 w-3" />
                                Edit
                            </Link>
                            <button
                                @click="confirmDelete(department)"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                            >
                                <Trash2 class="h-3 w-3" />
                                Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="departments.links && departments.links.length > 3" class="mt-6 flex justify-center">
                    <nav class="flex items-center gap-1">
                        <Link
                            v-for="link in departments.links"
                            :key="link.url"
                            :href="link.url || '#'"
                            :class="[
                                'inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                link.active ? 'bg-blue-600 text-white' : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700',
                            ]"
                            v-html="cleanLabel(link.label)"
                        />
                    </nav>
                </div>
            </template>
        </div>
    </AppLayout>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Department</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Are you sure you want to delete "{{ departmentToDelete?.name }}"? This action cannot be undone.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex gap-3">
                <button
                    @click="cancelDelete"
                    class="flex-1 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                >
                    Cancel
                </button>
                <button
                    @click="deleteDepartment"
                    class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

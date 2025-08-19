<template>
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/admin' }, { title: 'Officials', href: '/admin/officials' }]">
        <div class="flex items-center justify-between px-6 py-10 shadow-lg rounded-lg mt-5 mb-5 bg-gradient-to-r from-sky-600 to-sky-200">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Officials</h1>
                <p class="text-white">Manage municipal officials, positions, and bio.</p>
            </div>
            <Link
                href="/admin/officials/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add New Official
            </Link>
        </div>

        <!-- Officials by Department -->
        <div class="mt-4 rounded bg-white p-8 shadow">
            <div class="space-y-6">

                <!-- Case 1: No departments at all -->
                <div v-if="!officialsByDepartment || Object.keys(officialsByDepartment).length === 0"
                    class="text-center py-12">
                    <User name="official" class="mx-auto h-16 w-16 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No record of officials</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new official.</p>
                </div>

                <!-- Case 2: Departments exist -->
                <div v-else v-for="(departmentOfficials, departmentName) in officialsByDepartment" :key="departmentName">

                    <!-- Department Header -->
                    <div class="mb-2">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ departmentName }}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ departmentOfficials.length }} official{{ departmentOfficials.length !== 1 ? 's' : '' }}
                        </p>
                    </div>

                    <!-- Officials Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2"></th>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">Position</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Term</th>
                                    <!-- <th class="px-4 py-2 text-left">Bio</th> -->
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- No officials in this department -->
                                <tr v-if="departmentOfficials.length === 0">
                                    <td colspan="7" class="text-center py-8 text-gray-500">
                                        No officials in this department
                                    </td>
                                </tr>

                                <!-- Officials list -->
                                <tr v-else v-for="official in departmentOfficials" :key="official.id"
                                    class="border-t border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-800"
                                    @click="router.visit(`/admin/officials/${official.id}`)">

                                    <!-- Photo -->
                                    <td class="px-4 py-4">
                                        <div class="h-12 w-12 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                                            <img
                                                v-if="official.photo"
                                                :src="`/storage/${official.photo}`"
                                                :alt="official.first_name + ' ' + official.middle_name + ' ' + official.last_name"
                                                class="h-full w-full object-cover"
                                            />
                                            <div v-else class="flex h-full w-full items-center justify-center">
                                                <User class="h-6 w-6 text-gray-400" />
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Name -->
                                    <td class="px-4 py-4 font-semibold text-gray-900 dark:text-white">
                                        {{ (official.last_name + ', ' + official.first_name + ' ' + (official.middle_name ?? '')).toUpperCase() }}
                                    </td>

                                    <!-- Position -->
                                    <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
                                        {{ official.position }}
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-4">
                                        <span
                                            :class="[
                                                'inline-flex items-center rounded-full px-2 py-1 text-xs font-medium',
                                                official.status === 'active'
                                                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                                    : official.status === 'former'
                                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200'
                                                        : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                                            ]"
                                        >
                                            {{ official.status === 'active' ? 'Active' : official.status === 'former' ? 'Former' : 'Inactive' }}
                                        </span>
                                    </td>

                                    <!-- Term -->
                                    <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
                                        <span v-if="official.start_of_term || official.end_of_term">
                                            {{ official.start_of_term ? new Date(official.start_of_term).getFullYear() : '' }}
                                            {{ official.end_of_term ? `- ${new Date(official.end_of_term).getFullYear()}` : '' }}
                                        </span>
                                    </td>

                                    <!-- Bio -->
                                    <!-- <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400 max-w-xs truncate">
                                        {{ official.bio }}
                                    </td> -->

                                    <!-- Actions -->
                                    <td class="px-4 py-4 space-x-2">
                                        <Link
                                            :href="`/admin/officials/${official.id}/edit`"
                                            @click.stop
                                            class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-gray-600 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-600"
                                        >
                                            <Edit class="h-3 w-3" /> Edit
                                        </Link>
                                        <button
                                            @click.stop="confirmDelete(official, $event)"
                                            class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                                        >
                                            <Trash2 class="h-3 w-3" /> Delete
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <!-- Delete Confirmation Modal -->
        <div
            v-if="showDeleteModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 bg-opacity-50 transition-opacity"
        >
            <!-- Modal Container -->
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md p-6 transform transition-all animate-fadeIn"
            >
                <!-- Header -->
                <div class="flex items-center justify-between mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <AlertCircle class="h-5 w-5 text-red-500 mr-2" />
                    Confirm Deletion
                </h3>
                <button
                    @click="cancelDelete"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                >
                    <X class="h-5 w-5" />
                </button>
                </div>

                <!-- Body -->
                <div class="mb-6">
                <p class="text-gray-700 dark:text-gray-300 mb-2">
                    Are you sure you want to delete this official?
                </p>
                <p v-if="officialToDelete" class="font-medium text-gray-900 dark:text-white">
                    {{ officialToDelete.first_name }} {{ officialToDelete.middle_name }} {{ officialToDelete.last_name }} - {{ officialToDelete.position }}
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    This action cannot be undone.
                </p>
                </div>

                <!-- Footer -->
                <div class="flex justify-end space-x-3">
                <button
                    @click="cancelDelete"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition"
                >
                    Cancel
                </button>
                <button
                    @click="handleDelete"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800 transition"
                >
                    Delete
                </button>
                </div>
            </div>
        </div>

    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Plus, Calendar, Edit, Eye, Trash2, User, X, AlertCircle } from 'lucide-vue-next';
import { ref } from 'vue';

const officials = usePage().props.officials as any;

// Group officials by department for better organization
const officialsByDepartment = officials.data.reduce((acc: any, official: any) => {
    const deptName = official.department?.name || 'No Department';
    if (!acc[deptName]) {
        acc[deptName] = [];
    }
    acc[deptName].push(official);
    return acc;
}, {});

// Delete confirmation modal
const showDeleteModal = ref(false);
const officialToDelete = ref<any>(null);

function confirmDelete(official: any, event: Event) {
    event.stopPropagation();
    officialToDelete.value = official;
    showDeleteModal.value = true;
}

function handleDelete() {
    if (officialToDelete.value) {
        router.delete(`/admin/officials/${officialToDelete.value.id}`, {
            preserveScroll: true,
            preserveState: false,
            onSuccess: () => {
                showDeleteModal.value = false;
                officialToDelete.value = null;
            }
        });
    }
}

function cancelDelete() {
    showDeleteModal.value = false;
    officialToDelete.value = null;
}
</script>

<style scoped>
    @keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
    }
    .animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
    }
</style>

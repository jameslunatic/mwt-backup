<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Officials', href: '/admin/officials' },
        ]"
    >
        <!-- Page Header -->
        <div
            class="flex flex-col space-y-4 rounded-xl border border-gray-200 bg-white px-6 py-6 shadow-sm md:flex-row md:items-center md:justify-between md:space-y-0 dark:border-gray-700 dark:bg-gray-800"
        >
            <div class="space-y-1">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Officials</h1>
                <p class="text-sm text-gray-600 dark:text-gray-300">Manage municipal officials, positions, and biographical information</p>
            </div>
            <Link
                href="/admin/officials/create"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-600"
            >
                <Plus class="mr-2 h-4 w-4" />
                Add New Official
            </Link>
        </div>

        <!-- Officials by Department -->
        <div class="mt-6 space-y-8">
            <!-- Empty State -->
            <div
                v-if="!officials || officials.length === 0"
                class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-700"
            >
                <User class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" />
                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No officials found</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by adding your first official.</p>
                <Link
                    href="/admin/officials/create"
                    class="mt-6 inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700"
                >
                    <Plus class="mr-2 h-4 w-4" />
                    Add Official
                </Link>
            </div>

            <!-- Officials by Type -->
            <div v-else class="space-y-8">
                <!-- Appointive Officials -->
                <div v-if="officialsByType.appointive?.length" class="space-y-4">
                    <div class="mx-auto w-full max-w-6xl rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                        <h2 class="text-lg font-semibold text-blue-900 dark:text-blue-100">Appointive Officials</h2>
                        <p class="text-sm text-blue-700 dark:text-blue-300">
                            {{ officialsByType.appointive.length }} {{ officialsByType.appointive.length === 1 ? 'official' : 'officials' }}
                        </p>
                    </div>
                    <div
                        class="mx-auto w-full max-w-6xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr>
                                        <th
                                            scope="col"
                                            class="py-3.5 pr-3 pl-4 text-left text-sm font-semibold text-gray-900 sm:pl-6 dark:text-gray-100"
                                        >
                                            Official
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Position
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Department
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Status
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Term</th>
                                        <th scope="col" class="relative py-3.5 pr-4 pl-3 sm:pr-6">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr
                                        v-for="official in officialsByType.appointive"
                                        :key="official.id"
                                        class="group cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
                                        @click="router.visit(`/admin/officials/${official.id}`)"
                                    >
                                        <td class="py-4 pr-3 pl-4 text-sm whitespace-nowrap sm:pl-6">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
                                                    <img
                                                        v-if="official.photo_url"
                                                        :src="official.photo_url"
                                                        :alt="official.name"
                                                        class="h-full w-full object-cover"
                                                    />
                                                    <div v-else class="flex h-full w-full items-center justify-center text-gray-400">
                                                        <User class="h-5 w-5" />
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="font-medium text-gray-900 dark:text-white">{{ official.name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-300">
                                            {{ official.position }}
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-300">
                                            {{ official.department?.name || 'N/A' }}
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                                    official.status === 'active'
                                                        ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200'
                                                        : official.status === 'former'
                                                          ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-200'
                                                          : 'bg-gray-100 text-gray-800 dark:bg-gray-700/50 dark:text-gray-300',
                                                ]"
                                            >
                                                {{ official.status === 'active' ? 'Active' : official.status === 'former' ? 'Former' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-300">
                                            <span v-if="official.start_of_term || official.end_of_term">
                                                {{ official.start_of_term ? new Date(official.start_of_term).getFullYear() : '' }}
                                                {{ official.end_of_term ? `- ${new Date(official.end_of_term).getFullYear()}` : '' }}
                                            </span>
                                            <span v-else class="text-gray-400 dark:text-gray-500">-</span>
                                        </td>
                                        <td class="relative py-4 pr-4 pl-3 text-right text-sm font-medium whitespace-nowrap sm:pr-6">
                                            <div class="flex items-center justify-end space-x-2 opacity-0 transition-opacity group-hover:opacity-100">
                                                <Link
                                                    :href="`/admin/officials/${official.id}/edit`"
                                                    @click.stop
                                                    class="inline-flex items-center rounded-lg p-1.5 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                                                    title="Edit"
                                                >
                                                    <Edit class="h-4 w-4" />
                                                </Link>
                                                <button
                                                    @click.stop="confirmDelete(official, $event)"
                                                    class="inline-flex items-center rounded-lg p-1.5 text-red-500 transition-colors hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/30 dark:hover:text-red-300"
                                                    title="Delete"
                                                >
                                                    <Trash2 class="h-4 w-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Elective Officials -->
                <div v-if="officialsByType.elective?.length" class="space-y-4">
                    <div class="mx-auto w-full max-w-6xl rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                        <h2 class="text-lg font-semibold text-green-900 dark:text-green-100">Elective Officials</h2>
                        <p class="text-sm text-green-700 dark:text-green-300">
                            {{ officialsByType.elective.length }} {{ officialsByType.elective.length === 1 ? 'official' : 'officials' }}
                        </p>
                    </div>
                    <div
                        class="mx-auto w-full max-w-6xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr>
                                        <th
                                            scope="col"
                                            class="py-3.5 pr-3 pl-4 text-left text-sm font-semibold text-gray-900 sm:pl-6 dark:text-gray-100"
                                        >
                                            Official
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Position
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Department
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            Status
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Term</th>
                                        <th scope="col" class="relative py-3.5 pr-4 pl-3 sm:pr-6">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr
                                        v-for="official in officialsByType.elective"
                                        :key="official.id"
                                        class="group cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
                                        @click="router.visit(`/admin/officials/${official.id}`)"
                                    >
                                        <td class="py-4 pr-3 pl-4 text-sm whitespace-nowrap sm:pl-6">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
                                                    <img
                                                        v-if="official.photo_url"
                                                        :src="official.photo_url"
                                                        :alt="official.name"
                                                        class="h-full w-full object-cover"
                                                    />
                                                    <div v-else class="flex h-full w-full items-center justify-center text-gray-400">
                                                        <User class="h-5 w-5" />
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="font-medium text-gray-900 dark:text-white">{{ official.name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-300">
                                            {{ official.position }}
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-300">
                                            {{ official.department?.name || 'N/A' }}
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap">
                                            <span
                                                :class="[
                                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                                    official.status === 'active'
                                                        ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200'
                                                        : official.status === 'former'
                                                          ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-200'
                                                          : 'bg-gray-100 text-gray-800 dark:bg-gray-700/50 dark:text-gray-300',
                                                ]"
                                            >
                                                {{ official.status === 'active' ? 'Active' : official.status === 'former' ? 'Former' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-600 dark:text-gray-300">
                                            <span v-if="official.start_of_term || official.end_of_term">
                                                {{ official.start_of_term ? new Date(official.start_of_term).getFullYear() : '' }}
                                                {{ official.end_of_term ? `- ${new Date(official.end_of_term).getFullYear()}` : '' }}
                                            </span>
                                            <span v-else class="text-gray-400 dark:text-gray-500">-</span>
                                        </td>
                                        <td class="relative py-4 pr-4 pl-3 text-right text-sm font-medium whitespace-nowrap sm:pr-6">
                                            <div class="flex items-center justify-end space-x-2 opacity-0 transition-opacity group-hover:opacity-100">
                                                <Link
                                                    :href="`/admin/officials/${official.id}/edit`"
                                                    @click.stop
                                                    class="inline-flex items-center rounded-lg p-1.5 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                                                    title="Edit"
                                                >
                                                    <Edit class="h-4 w-4" />
                                                </Link>
                                                <button
                                                    @click.stop="confirmDelete(official, $event)"
                                                    class="inline-flex items-center rounded-lg p-1.5 text-red-500 transition-colors hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/30 dark:hover:text-red-300"
                                                    title="Delete"
                                                >
                                                    <Trash2 class="h-4 w-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Officials Table Component -->
                <!-- <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700/50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-gray-100 sm:pl-6">Official</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Position</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Department</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Status</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Term</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">

                                <tr v-if="officials.length === 0">
                                    <td colspan="6" class="px-3 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No officials found
                                    </td>
                                </tr>


                                <tr
                                    v-else
                                    v-for="official in officials"
                                    :key="official.id"
                                    class="group cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
                                    @click="router.visit(`/admin/officials/${official.id}`)"
                                >

                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
                                                <img
                                                    v-if="official.photo_url"
                                                    :src="official.photo_url"
                                                    :alt="official.name"
                                                    class="h-full w-full object-cover"
                                                />
                                                <div v-else class="flex h-full w-full items-center justify-center text-gray-400">
                                                    <User class="h-5 w-5" />
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-gray-900 dark:text-white">{{ official.name }}</div>
                                            </div>
                                        </div>
                                    </td>


                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ official.position }}
                                    </td>


                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ official.department?.name || 'N/A' }}
                                    </td>


                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span
                                            :class="[
                                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                                official.status === 'active'
                                                    ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200'
                                                    : official.status === 'former'
                                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-200'
                                                        : 'bg-gray-100 text-gray-800 dark:bg-gray-700/50 dark:text-gray-300'
                                            ]"
                                        >
                                            {{ official.status === 'active' ? 'Active' : official.status === 'former' ? 'Former' : 'Inactive' }}
                                        </span>
                                    </td>


                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        <span v-if="official.start_of_term || official.end_of_term">
                                            {{ official.start_of_term ? new Date(official.start_of_term).getFullYear() : '' }}
                                            {{ official.end_of_term ? `- ${new Date(official.end_of_term).getFullYear()}` : '' }}
                                        </span>
                                        <span v-else class="text-gray-400 dark:text-gray-500">-</span>
                                    </td>


                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="flex items-center justify-end space-x-2 opacity-0 transition-opacity group-hover:opacity-100">
                                            <Link
                                                :href="`/admin/officials/${official.id}/edit`"
                                                @click.stop
                                                class="inline-flex items-center rounded-lg p-1.5 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                                                title="Edit"
                                            >
                                                <Edit class="h-4 w-4" />
                                            </Link>
                                            <button
                                                @click.stop="confirmDelete(official, $event)"
                                                class="inline-flex items-center rounded-lg p-1.5 text-red-500 transition-colors hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/30 dark:hover:text-red-300"
                                                title="Delete"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> -->
            </div>
        </div>
        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity dark:bg-gray-900/80"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 dark:bg-gray-800"
                    >
                        <div class="absolute top-0 right-0 hidden pt-4 pr-4 sm:block">
                            <button
                                type="button"
                                @click="cancelDelete"
                                class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-gray-800 dark:hover:text-gray-300"
                            >
                                <span class="sr-only">Close</span>
                                <X class="h-6 w-6" />
                            </button>
                        </div>
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10"
                            >
                                <AlertCircle class="h-6 w-6 text-red-600" />
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-base leading-6 font-semibold text-gray-900 dark:text-white" id="modal-title">Delete Official</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Are you sure you want to delete this official? This action cannot be undone.
                                    </p>
                                    <div v-if="officialToDelete" class="mt-4 rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ officialToDelete.name }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ officialToDelete.position }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            <button
                                type="button"
                                @click="handleDelete"
                                class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto"
                            >
                                Delete
                            </button>
                            <button
                                type="button"
                                @click="cancelDelete"
                                class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 ring-inset hover:bg-gray-50 sm:mt-0 sm:w-auto dark:bg-gray-700 dark:text-white dark:ring-gray-600 dark:hover:bg-gray-600"
                            >
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { useToasts } from '@/stores/toast';
import { Link, router, usePage } from '@inertiajs/vue3';
import { onClickOutside } from '@vueuse/core';
import { AlertCircle, Edit, Plus, Trash2, User, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const pageProps = usePage().props as any;
const { showToast } = useToasts();
const officials = ref(pageProps.officials?.data || []);

// Group officials by type (appointive/elective)
const officialsByType = computed(() => {
    return officials.value.reduce(
        (acc: any, official: any) => {
            const type = official.official_type || 'appointive';
            if (!acc[type]) {
                acc[type] = [];
            }
            acc[type].push(official);
            return acc;
        },
        { appointive: [], elective: [] },
    );
});

// Delete confirmation modal
const showDeleteModal = ref(false);
const officialToDelete = ref<any>(null);
const isDeleting = ref(false);

function confirmDelete(official: any, event: Event) {
    event.stopPropagation();
    officialToDelete.value = official;
    showDeleteModal.value = true;
}

function handleDelete() {
    if (!officialToDelete.value) return;

    isDeleting.value = true;

    router.delete(`/admin/officials/${officialToDelete.value.id}`, {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            showDeleteModal.value = false;
            officialToDelete.value = null;
            isDeleting.value = false;
            showToast('Official deleted successfully.', 'success');
        },
        onError: (errors) => {
            isDeleting.value = false;
            // Show error toast with incident ID if available
            const incidentId = pageProps.incident_id;
            let errorMessage = 'Failed to delete official. ';

            if (incidentId) {
                errorMessage += `Please contact support with incident ID: ${incidentId}`;
            } else {
                errorMessage += 'Please try again.';
            }

            showToast(errorMessage, 'error', 5000);
        },
    });
}

function cancelDelete() {
    if (isDeleting.value) return;
    showDeleteModal.value = false;
    officialToDelete.value = null;
}

// Close modal when clicking outside
const modalRef = ref<HTMLElement | null>(null);

onClickOutside(modalRef, () => {
    if (showDeleteModal.value) {
        cancelDelete();
    }
});
</script>

<style scoped>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeIn {
    animation: fadeIn 0.15s ease-out;
}

/* Smooth transitions for interactive elements */
a,
button,
.transition-colors {
    transition-property:
        color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

/* Better focus states */
button:focus-visible,
a:focus-visible {
    outline: none;
    --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
    --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
    box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);
    --tw-ring-opacity: 1;
    --tw-ring-color: rgb(59 130 246 / var(--tw-ring-opacity));
    --tw-ring-offset-width: 2px;
}

.dark button:focus-visible,
.dark a:focus-visible {
    --tw-ring-color: rgb(37 99 235 / var(--tw-ring-opacity));
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 0.5rem;
    height: 0.5rem;
}

::-webkit-scrollbar-track {
    background-color: rgb(243 244 246);
}

.dark ::-webkit-scrollbar-track {
    background-color: rgb(31 41 55);
}

::-webkit-scrollbar-thumb {
    background-color: rgb(209 213 219);
    border-radius: 9999px;
}

::-webkit-scrollbar-thumb:hover {
    background-color: rgb(156 163 175);
}

.dark ::-webkit-scrollbar-thumb {
    background-color: rgb(75 85 99);
}

.dark ::-webkit-scrollbar-thumb:hover {
    background-color: rgb(107 114 128);
}
</style>

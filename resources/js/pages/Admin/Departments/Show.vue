<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Undo2, Pencil } from 'lucide-vue-next';

const department = usePage().props.department as any;
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Departments', href: '/admin/departments' },
            { title: department.name, href: `/admin/departments/${department.id}` },
        ]"
    >
        <!-- Header Section -->
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg border border-gray-200 bg-white px-6 py-10 shadow-lg dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Department Details</h1>
                <p class="text-gray-500 dark:text-gray-400">View and manage department information</p>
            </div>
            <Link
                href="/admin/departments"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:bg-blue-700 dark:hover:bg-blue-600 dark:focus:ring-blue-600"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" /> Back to Departments
            </Link>
        </div>

        <!-- Main Content -->
        <div class="w-full overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
            <div class="space-y-6 p-6">
                <!-- Department Information -->
                <div class="space-y-4">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Department Information</h2>
                    
                    <div class="flex flex-col space-y-6 md:flex-row md:space-x-6 md:space-y-0">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            <div class="h-32 w-32 overflow-hidden rounded-full border-2 border-gray-200 bg-gray-100 dark:border-gray-700 dark:bg-gray-700">
                                <img 
                                    v-if="department.logo_url || department.logo" 
                                    :src="department.logo_url || `/storage/${department.logo}`" 
                                    :alt="department.name + ' logo'" 
                                    class="h-full w-full object-cover"
                                >
                                <div v-else class="flex h-full w-full items-center justify-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <dl class="grid flex-1 grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <!-- Name -->
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Department Name</dt>
                                <dd class="mt-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ department.name }}
                                    <span 
                                        class="ml-2 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        :class="{
                                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': department.status === 'active',
                                            'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': department.status === 'inactive'
                                        }"
                                    >
                                        {{ department.status === 'active' ? 'Active' : 'Inactive' }}
                                    </span>
                                </dd>
                            </div>

                            <!-- Acronym -->
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Acronym</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ department.acronym || 'N/A' }}
                                </dd>
                            </div>

                            <!-- Description -->
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-300 whitespace-pre-line">
                                    {{ department.description || 'No description provided' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="space-y-4 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Contact Information</h2>
                    
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <!-- Email -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="mt-1">
                                <a 
                                    v-if="department.contact_email" 
                                    :href="`mailto:${department.contact_email}`" 
                                    class="text-sm text-blue-600 hover:underline dark:text-blue-400 dark:hover:text-blue-300"
                                >
                                    {{ department.contact_email }}
                                </a>
                                <span v-else class="text-sm text-gray-500 dark:text-gray-400">N/A</span>
                            </dd>
                        </div>

                        <!-- Phone -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="mt-1">
                                <a 
                                    v-if="department.contact_phone" 
                                    :href="`tel:${department.contact_phone}`" 
                                    class="text-sm text-blue-600 hover:underline dark:text-blue-400 dark:hover:text-blue-300"
                                >
                                    {{ department.contact_phone }}
                                </a>
                                <span v-else class="text-sm text-gray-500 dark:text-gray-400">N/A</span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Actions -->
                <div class="flex justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        <p>Last updated: {{ new Date(department.updated_at).toLocaleString() }}</p>
                    </div>
                    <div class="space-x-3">
                        <Link
                            :href="`/admin/departments`"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            <Undo2 class="mr-2 h-4 w-4" />
                            Back to List
                        </Link>
                        <Link
                            :href="`/admin/departments/${department.id}/edit`"
                            class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:bg-blue-700 dark:hover:bg-blue-600 dark:focus:ring-blue-600"
                        >
                            <Pencil class="mr-2 h-4 w-4" />
                            Edit Department
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
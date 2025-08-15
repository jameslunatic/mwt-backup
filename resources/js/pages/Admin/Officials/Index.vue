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
        <!-- <div class="space-y-6">
            <div
                v-for="(departmentOfficials, departmentName) in officialsByDepartment"
                :key="departmentName"
                class="rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ departmentName }}</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ departmentOfficials.length }} official{{ departmentOfficials.length !== 1 ? 's' : '' }}</p>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="official in departmentOfficials"
                        :key="official.id"
                        class="group relative rounded-lg border border-gray-200 bg-white p-4 transition-all hover:border-blue-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-700 dark:hover:border-blue-600"
                    >

                        <div class="mb-4 flex items-center gap-4">
                            <div class="h-16 w-16 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                                <img
                                    v-if="official.photo"
                                    :src="`/storage/${official.photo}`"
                                    :alt="official.name"
                                    class="h-full w-full object-cover"
                                />
                                <div v-else class="flex h-full w-full items-center justify-center">
                                    <User class="h-8 w-8 text-gray-400" />
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ official.name }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ official.position }}</p>
                                <div class="mt-1 flex items-center gap-2">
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
                                </div>
                            </div>
                        </div>


                        <div v-if="official.start_of_term || official.end_of_term" class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                            <div class="flex items-center gap-1">
                                <Calendar class="h-4 w-4" />
                                <span>
                                    {{ official.start_of_term ? new Date(official.start_of_term).getFullYear() : '' }}
                                    {{ official.end_of_term ? `- ${new Date(official.end_of_term).getFullYear()}` : '' }}
                                </span>
                            </div>
                        </div>


                        <div v-if="official.bio" class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                            <p class="line-clamp-2">{{ official.bio }}</p>
                        </div>


                        <div class="flex items-center gap-2">
                            <Link
                                :href="`/admin/officials/${official.id}`"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/20"
                            >
                                <Eye class="h-3 w-3" />
                                View
                            </Link>
                            <Link
                                :href="`/admin/officials/${official.id}/edit`"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-gray-600 transition-colors hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-600"
                            >
                                <Edit class="h-3 w-3" />
                                Edit
                            </Link>
                            <button
                                @click="router.delete(`/admin/officials/${official.id}`)"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                            >
                                <Trash2 class="h-3 w-3" />
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Officials by Department -->
        <div class="mt-4 rounded bg-white p-8 shadow">
            <div class="space-y-6">
                <div v-for="(departmentOfficials, departmentName) in officialsByDepartment" :key="departmentName">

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
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200"></th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Name</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Position</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Status</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Term</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Bio</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="official in departmentOfficials" :key="official.id"
                                    class="border-t border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-800"
                                    @click="router.visit(`/admin/officials/${official.id}`)">

                                    <!-- Photo -->
                                    <td class="px-4 py-4">
                                        <div class="h-12 w-12 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                                            <img
                                                v-if="official.photo"
                                                :src="`/storage/${official.photo}`"
                                                :alt="official.name"
                                                class="h-full w-full object-cover"
                                            />
                                            <div v-else class="flex h-full w-full items-center justify-center">
                                                <User class="h-6 w-6 text-gray-400" />
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Name -->
                                    <td class="px-4 py-4 font-semibold text-gray-900 dark:text-white">
                                        {{ official.name }}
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
                                    <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400 max-w-xs truncate">
                                        {{ official.bio }}
                                    </td>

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
                                            @click.stop="router.delete(`/admin/officials/${official.id}`)"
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


    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Plus, Calendar, Edit, Eye, Trash2, User } from 'lucide-vue-next';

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
</script>

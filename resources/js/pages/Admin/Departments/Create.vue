<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const form = useForm({
    name: '',
    head: '',
    description: '',
    contact: '',
    status: 'active',
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Departments', href: '/admin/departments' },
            { title: 'Add Department', href: '/admin/departments/create' },
        ]"
    >
        <PageHeader title="Create New Department" subtitle="Add a new department">
            <template #actions>
                <Link
                    href="/admin/departments"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Departments
                </Link>
            </template>
        </PageHeader>
        <!--<form @submit.prevent="form.post('/admin/departments')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow dark:bg-gray-800">
            <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-white">Name</label>
                <input
                    v-model="form.name"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    required
                />
                <div v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-white">Head</label>
                <input
                    v-model="form.head"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
                <div v-if="form.errors.head" class="text-sm text-red-600">{{ form.errors.head }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-white">Description</label>
                <textarea
                    v-model="form.description"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    rows="3"
                ></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-white">Contact</label>
                <input
                    v-model="form.contact"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
                <div v-if="form.errors.contact" class="text-sm text-red-600">{{ form.errors.contact }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-gray-700 dark:text-white">Status</label>
                <select
                    v-model="form.status"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                >
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Create
                </button>
            </div>
        </form>-->

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form @submit.prevent="form.post('/admin/departments')" class="mx-auto mt-4 space-y-6 rounded-lg bg-white p-8 shadow-lg dark:bg-gray-800">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Department Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter department name"
                        required
                    />
                    <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Head</label>
                    <input
                        v-model="form.head"
                        type="text"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter full name"
                        required
                    />
                    <p v-if="form.errors.head" class="text-sm text-red-600">{{ form.errors.head }}</p>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="4"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Write a short description..."
                    ></textarea>
                    <p v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</p>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Contact</label>
                    <input
                        v-model="form.contact"
                        type="text"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter contact number"
                        required
                    />
                    <p v-if="form.errors.contact" class="text-sm text-red-600">{{ form.errors.contact }}</p>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    >
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                </div>
                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        Create
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

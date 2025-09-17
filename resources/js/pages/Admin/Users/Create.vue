<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'viewer',
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Users', href: '/admin/users' },
            { title: 'Add User', href: '/admin/users/create' },
        ]"
    >
        <PageHeader title="Add User" subtitle="Add a new user to manage the site">
            <template #actions>
                <Link
                    href="/admin/users"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Users
                </Link>
            </template>
        </PageHeader>
        <form @submit.prevent="form.post('/admin/users')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Name</label>
                <input v-model="form.name" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Email</label>
                <input v-model="form.email" type="email" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.email" class="text-sm text-red-600">{{ form.errors.email }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Role</label>
                <select v-model="form.role" class="w-full rounded border px-3 py-2">
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                    <option value="viewer">Viewer</option>
                </select>
                <div v-if="form.errors.role" class="text-sm text-red-600">{{ form.errors.role }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Password</label>
                <input v-model="form.password" type="password" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.password" class="text-sm text-red-600">{{ form.errors.password }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" class="w-full rounded border px-3 py-2" required />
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
    </AppLayout>
</template>

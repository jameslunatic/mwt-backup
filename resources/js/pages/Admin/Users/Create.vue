<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'viewer',
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Add User</h1>
                <Link href="/admin/users" class="text-blue-600 hover:underline">Back to Users</Link>
            </div>
        </template>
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

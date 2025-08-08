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
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Add User</h1>
                <Link href="/admin/users" class="text-blue-600 hover:underline dark:text-blue-400 dark:hover:text-blue-300">Back to Users</Link>
            </div>
        </template>
        <form @submit.prevent="form.post('/admin/users')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded-lg border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800/50 dark:backdrop-blur-sm">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                <input 
                    v-model="form.name" 
                    type="text" 
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" 
                    required 
                />
                <div v-if="form.errors.name" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.name }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input 
                    v-model="form.email" 
                    type="email" 
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" 
                    required 
                />
                <div v-if="form.errors.email" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.email }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
                <select 
                    v-model="form.role" 
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200"
                >
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                    <option value="viewer">Viewer</option>
                </select>
                <div v-if="form.errors.role" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.role }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input 
                    v-model="form.password" 
                    type="password" 
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" 
                    required 
                />
                <div v-if="form.errors.password" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.password }}</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                <input 
                    v-model="form.password_confirmation" 
                    type="password" 
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 transition-colors duration-200" 
                    required 
                />
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    {{ form.processing ? 'Creating...' : 'Create' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>

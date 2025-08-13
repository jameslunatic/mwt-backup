<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const department = usePage().props.department as any;
const form = useForm({
    name: department.name,
    head: department.head,
    description: department.description,
    contact: department.contact,
    status: department.status,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Department</h1>
                <Link href="/admin/departments" class="text-blue-600 hover:underline">Back to Departments</Link>
            </div>
        </template>
        <form
            @submit.prevent="form.patch(`/admin/departments/${department.id}`)"
            class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow"
        >
            <div>
                <label class="mb-1 block font-semibold">Name</label>
                <input v-model="form.name" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</div>
            </div>
<<<<<<< HEAD
            <div>
                <label class="mb-1 block font-semibold">Head</label>
                <input v-model="form.head" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.head" class="text-sm text-red-600">{{ form.errors.head }}</div>
=======

            <!-- Department Logo -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <Image class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Department Logo</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Upload a logo or image for the department</p>
                    </div>
                </div>
                
                <PhotoInput
                    v-model="form.logo"
                    :label="department.logo ? 'Replace Department Logo' : 'Department Logo'"
                    placeholder="Enter logo URL, upload, or paste from clipboard"
                    :error="form.errors.logo"
                    aspect-ratio="1/1"
                    accept="image/png,image/jpeg,image/webp,image/svg+xml"
                    :required="false"
                    help-text="Recommended size: 400x400px (1:1 aspect ratio). SVG, PNG, JPG, or WebP"
                    @error="(message) => { form.errors.logo = message }"
                />
                <p v-if="department.logo" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Upload a new logo to replace the current one</p>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
            </div>
            <div>
                <label class="mb-1 block font-semibold">Description</label>
                <textarea v-model="form.description" class="w-full rounded border px-3 py-2" rows="3"></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Contact</label>
                <input v-model="form.contact" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.contact" class="text-sm text-red-600">{{ form.errors.contact }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2">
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
                    Update
                </button>
            </div>
        </form>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const official = usePage().props.official as any;
const departments = usePage().props.departments as Array<{ id: number; name: string }>;
const form = useForm({
    name: official.name,
    position: official.position,
    department_id: official.department_id,
    start_of_term: official.start_of_term,
    end_of_term: official.end_of_term,
    status: official.status,
    photo: official.photo,
    bio: official.bio,
});
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/admin' }, { title: 'Officials', href: '/admin/officials' }, { title: 'Edit' }]">
        <div class="flex items-center justify-between px-6 py-10 border shadow-lg rounded-lg mt-5 mb-5">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold">Edit Official</h1>
                <p class="">Manage municipal officials, positions, and bio.</p>
            </div>
            <Link
                href="/admin/officials"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                Back to Official
            </Link>
        </div>

        <div class="w-full">
            <form @submit.prevent="form.patch(`/admin/officials/${official.id}`)" class="mt-4 space-y-6 rounded bg-white p-8 shadow">
                <div>
                    <label class="mb-1 block font-semibold">Name</label>
                    <input v-model="form.name" type="text" class="w-full rounded border px-3 py-2" required />
                    <div v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold">Position</label>
                    <input v-model="form.position" type="text" class="w-full rounded border px-3 py-2" required />
                    <div v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold">Department</label>
                    <select v-model="form.department_id" class="w-full rounded border px-3 py-2" required>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                    </select>
                    <div v-if="form.errors.department_id" class="text-sm text-red-600">{{ form.errors.department_id }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold">Start of Term</label>
                    <input v-model="form.start_of_term" type="date" class="w-full rounded border px-3 py-2" required />
                    <div v-if="form.errors.start_of_term" class="text-sm text-red-600">{{ form.errors.start_of_term }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold">End of Term</label>
                    <input v-model="form.end_of_term" type="date" class="w-full rounded border px-3 py-2" required />
                    <div v-if="form.errors.end_of_term" class="text-sm text-red-600">{{ form.errors.end_of_term }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold">Status</label>
                    <select v-model="form.status" class="w-full rounded border px-3 py-2">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="former">Former</option>
                    </select>
                    <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold">Photo URL</label>
                    <input v-model="form.photo" type="text" class="w-full rounded border px-3 py-2" />
                    <div v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</div>
                </div>


                <div>
                    <label class="mb-1 block font-semibold">Bio</label>
                    <textarea v-model="form.bio" class="w-full rounded border px-3 py-2" rows="4" />
                    <div v-if="form.errors.bio" class="text-sm text-red-600">{{ form.errors.bio }}</div>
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
        </div>
    </AppLayout>
</template>

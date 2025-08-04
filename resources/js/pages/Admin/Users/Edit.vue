<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const user = usePage().props.user as any;
const form = useForm<{
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: string;
    profile_photo: File | null;
}>({
    name: user.name,
    email: user.email,
    password: '',
    password_confirmation: '',
    role: user.role,
    profile_photo: null,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit User</h1>
                <Link href="/admin/users" class="text-blue-600 hover:underline">Back to Users</Link>
            </div>
        </template>
        <form @submit.prevent="form.patch(`/admin/users/${user.id}`)" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow" enctype="multipart/form-data">
            <div>
                <label class="mb-1 block font-semibold">Profile Photo</label>
                <input type="file" @change="(e: Event) => { const target = e.target as HTMLInputElement | null; if (target && target.files) { form.profile_photo = target.files[0]; } }" accept="image/*" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.profile_photo" class="text-sm text-red-600">{{ form.errors.profile_photo }}</div>
                <div v-if="user.profile_photo_path" class="mt-2">
                    <img :src="`/storage/${user.profile_photo_path}`" alt="Profile Photo" class="h-20 w-20 rounded-full object-cover" />
                </div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Name</label>
                <input v-model="form.name" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Email</label>
                <input v-model="form.email" type="email" class="w-full rounded border bg-gray-100 px-3 py-2" disabled />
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
                <label class="mb-1 block font-semibold">Password <span class="text-xs text-gray-500">(leave blank to keep current)</span></label>
                <input v-model="form.password" type="password" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.password" class="text-sm text-red-600">{{ form.errors.password }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" class="w-full rounded border px-3 py-2" />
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

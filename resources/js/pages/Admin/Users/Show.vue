<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const user = usePage().props.user as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">User Details</h1>
                <Link href="/admin/users" class="text-blue-600 hover:underline">Back to Users</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Name:</span> {{ user.name }}</div>
            <div class="mb-4"><span class="font-semibold">Username:</span> {{ user.username }}</div>
            <div class="mb-4"><span class="font-semibold">Email:</span> {{ user.email }}</div>
            <div class="mb-4"><span class="font-semibold">Role:</span> {{ user.role }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(user.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(user.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/users/${user.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

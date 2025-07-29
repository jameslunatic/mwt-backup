<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const department = usePage().props.department as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Department Details</h1>
                <Link href="/admin/departments" class="text-blue-600 hover:underline">Back to Departments</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Name:</span> {{ department.name }}</div>
            <div class="mb-4"><span class="font-semibold">Head:</span> {{ department.head }}</div>
            <div class="mb-4"><span class="font-semibold">Description:</span> {{ department.description }}</div>
            <div class="mb-4"><span class="font-semibold">Contact:</span> {{ department.contact }}</div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ department.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(department.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(department.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/departments/${department.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >Edit</Link
                >
            </div>
        </div>
    </AppLayout>
</template>

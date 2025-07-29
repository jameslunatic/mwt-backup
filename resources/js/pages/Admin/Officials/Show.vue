<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const official = usePage().props.official as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Official Details</h1>
                <Link href="/admin/officials" class="text-blue-600 hover:underline">Back to Officials</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Name:</span> {{ official.name }}</div>
            <div class="mb-4"><span class="font-semibold">Position:</span> {{ official.position }}</div>
            <div class="mb-4">
                <span class="font-semibold">Photo:</span>
                <img v-if="official.photo" :src="official.photo" alt="Official Photo" class="mt-2 h-32 rounded" />
            </div>
            <div class="mb-4">
                <span class="font-semibold">Term:</span> {{ official.term_start ? new Date(official.term_start).getFullYear() : '' }} -
                {{ official.term_end ? new Date(official.term_end).getFullYear() : '' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ official.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(official.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(official.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/officials/${official.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

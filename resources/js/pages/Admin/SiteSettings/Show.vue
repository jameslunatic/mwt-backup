<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

const { siteSetting } = usePage().props as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">View Site Setting</h1>
                <Link href="/admin/sitesettings" class="text-blue-600 hover:underline">Back to Settings</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-2xl rounded bg-white p-8 shadow">
            <h2 class="mb-2 text-2xl font-bold">{{ siteSetting.key }}</h2>
            <div class="mb-4 text-gray-700">Value: {{ siteSetting.value }}</div>
            <div class="mt-8 text-xs text-gray-400">
                Created: {{ new Date(siteSetting.created_at).toLocaleString() }}<br />
                Last updated: {{ new Date(siteSetting.updated_at).toLocaleString() }}
            </div>
        </div>
    </AppLayout>
</template>

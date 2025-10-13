<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const settings = usePage().props.settings as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Site Settings</h1>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4 text-gray-700"><span class="font-semibold">Site Title:</span> {{ settings.site_title }}</div>
            <div class="mb-4">
                <span class="font-semibold text-gray-700">Logo:</span>
                <img v-if="settings.logo" :src="settings.logo" alt="Logo" class="mt-2 h-12" />
            </div>
            <div class="mb-4"><span class="font-semibold text-gray-700">Contact:</span> {{ settings.contact_phone }}</div>
            <div class="mb-4"><span class="font-semibold text-gray-700">Links:</span> {{ settings.links }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link href="/admin/sitesettings/edit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>

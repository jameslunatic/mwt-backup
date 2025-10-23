<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';
const settings = usePage().props.settings as any;
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Site Settings', href: '/admin/sitesettings' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Site Settings</h1>
                <p class="text-white">Manage the municipality website's details</p>
            </div>
            <Link
                href="/admin/sitesettings/edit"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Pencil class="mr-2 -ml-1 h-4 w-4" />
                Edit
            </Link>
        </div>
        <!-- <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Site Settings</h1>
            </div>
        </template> -->
        <div class="mx-auto mt-8 max-w-4xl space-y-6 rounded border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="mb-4 text-gray-600 text-gray-700 dark:text-gray-400">
                <span class="font-semibold text-gray-900 dark:text-white">Site Title:</span> {{ settings.site_title }}
            </div>
            <div class="mb-4">
                <span class="font-semibold text-gray-900 dark:text-white">Logo:</span>
                <img v-if="settings.logo" :src="settings.logo" alt="Logo" class="mt-2 h-12" />
            </div>
            <div class="text mb-4 text-gray-600 dark:text-gray-400">
                <span class="font-semibold text-gray-900 dark:text-white">Contact:</span> {{ settings.contact_phone }}
            </div>
            <div class="mb-4"><span class="font-semibold text-gray-900 dark:text-white">Links:</span> {{ settings.links }}</div>
            <!-- <div class="mt-6 flex justify-end gap-2">
                <Link href="/admin/sitesettings/edit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div> -->
        </div>
    </AppLayout>
</template>

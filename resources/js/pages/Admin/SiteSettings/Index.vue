<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Edit, Settings } from 'lucide-vue-next';
const settings = usePage().props.settings as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Site Settings</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your website configuration and branding</p>
                </div>
                <Link
                    href="/admin/sitesettings/edit"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Edit class="h-4 w-4" />
                    Edit Site
                </Link>
            </div>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Site Title:</span> {{ settings.site_title }}</div>
            <div class="mb-4">
                <span class="font-semibold">Logo:</span>
                <img v-if="settings.logo" :src="settings.logo" alt="Logo" class="mt-2 h-12" />
            </div>
            <div class="mb-4"><span class="font-semibold">Contact:</span> {{ settings.contact }}</div>
            <div class="mb-4"><span class="font-semibold">Links:</span> {{ settings.links }}</div>

            <!-- Quick Actions -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <Link
                        href="/admin/sitesettings/edit"
                        class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-all hover:border-blue-300 hover:bg-blue-50 dark:border-gray-700 dark:hover:border-blue-600 dark:hover:bg-blue-900/20"
                    >
                        <Edit class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white">Edit Site</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Update website configuration</p>
                        </div>
                    </Link>

                    <div class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <Settings class="h-5 w-5 text-gray-400" />
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white">System Info</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">View system configuration</p>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </AppLayout>
</template>

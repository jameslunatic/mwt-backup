<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const official = usePage().props.official as any;
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/admin' }, { title: 'Officials', href: '/admin/officials' }, { title: 'Details', href: `/admin/officials/${(usePage() as any).props.official.id}` }]">
        <div class="flex items-center justify-between px-6 py-10 border shadow-lg rounded-lg mt-5 mb-5">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold">View Office Details</h1>
                <p class="">View details and other information.</p>
            </div>
            <Link
                href="/admin/officials"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                Back to Officials
            </Link>
        </div>

        <div class="mt-6 rounded-lg bg-white shadow p-6 dark:bg-gray-800 dark:text-gray-100">
            <!-- Header -->
            <h2 class="text-xl font-bold mb-6 border-b border-gray-200 dark:border-gray-700 pb-3">
                Official Details
            </h2>

            <!-- Info section -->
            <div class="flex flex-col md:flex-row gap-8 items-start">

                <!-- Photo column -->
                <div v-if="official.photo_url" class="flex-shrink-0 w-full md:w-1/3">
                    <div class="border rounded-lg p-4 flex items-center justify-center h-full">
                        <img
                            :src="official.photo_url"
                            alt="Official Photo"
                            class="h-64 w-64 rounded-full object-cover border shadow"
                        />
                    </div>
                </div>

                <!-- Details column -->
                <div class="flex-1 w-full md:w-1/2 space-y-5">
                    <div>
                        <span class="block text-sm font-semibold text-gray-600 dark:text-gray-400">Name</span>
                        <span class="text-lg font-medium">{{ official.name }}</span>
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-gray-600 dark:text-gray-400">Position</span>
                        <span>{{ official.position }}</span>
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-gray-600 dark:text-gray-400">Department</span>
                        <span>{{ official.department?.name || '—' }}</span>
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-gray-600 dark:text-gray-400">Term</span>
                        <span>
                            {{ official.start_of_term ? new Date(official.start_of_term).getFullYear() : '' }}
                            {{ official.end_of_term ? ` - ${new Date(official.end_of_term).getFullYear()}` : '' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-gray-600 dark:text-gray-400">Status</span>
                        <span
                            :class="[
                                'inline-flex items-center rounded-full px-2 py-1 text-xs font-medium mt-1',
                                official.status === 'active'
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                    : official.status === 'former'
                                        ? 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200'
                                        : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                            ]"
                        >
                            {{ official.status }}
                        </span>
                    </div>

                    <div v-if="official.bio">
                        <span class="block text-sm font-semibold text-gray-600 dark:text-gray-400">Bio</span>
                        <p class="mt-1 whitespace-pre-line leading-relaxed">{{ official.bio }}</p>
                    </div>
                </div>
            </div>


            <!-- Actions -->
            <div class="mt-8 flex justify-end gap-2">
                <Link
                    :href="`/admin/officials/${official.id}/edit`"
                    class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 transition-colors"
                >
                    Edit
                </Link>
            </div>
        </div>

    </AppLayout>
</template>

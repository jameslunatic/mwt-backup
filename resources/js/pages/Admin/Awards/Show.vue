<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Awards', href: route('admin.awards.index') },
            { title: award.title, href: route('admin.awards.show', award.id) },
        ]"
    >
        <div
            class="mt-5 mb-5 flex items-center justify-between rounded-lg border border-gray-200 bg-white px-6 py-10 shadow-lg dark:border-gray-700 dark:bg-gray-800"
        >
            <div class="flex flex-col">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Award Details</h1>
                <p class="text-gray-500 dark:text-gray-400">View and manage award information</p>
            </div>
            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.awards.index')"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Awards
                </Link>
                <Link
                    :href="route('admin.awards.edit', award.id)"
                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-700 dark:hover:bg-blue-600 dark:focus:ring-blue-600"
                >
                    <Pencil class="mr-2 h-4 w-4" />
                    Edit Award
                </Link>
            </div>
        </div>

        <div class="w-full overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
            <div class="space-y-6 p-6">
                <div class="space-y-4">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Award Information</h2>

                    <div class="flex flex-col gap-6 md:flex-row md:gap-6">
                        <div class="flex-shrink-0">
                            <div
                                class="h-32 w-32 overflow-hidden rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-700 dark:bg-gray-700"
                            >
                                <img v-if="award.image_url" :src="award.image_url" :alt="award.title" class="h-full w-full object-cover" />
                                <div v-else class="flex h-full w-full items-center justify-center text-gray-400 dark:text-gray-500">
                                    <Icon name="award" class="h-12 w-12" />
                                </div>
                            </div>
                        </div>

                        <dl class="grid flex-1 grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Title</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ award.title }}</dd>
                            </div>

                            <!-- Sub-grid updated to 3 columns to line up Recipient, Date Awarded, and Category side-by-side -->
                            <div class="grid flex-1 grid-cols-1 gap-x-4 gap-y-6 sm:col-span-2 sm:grid-cols-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Recipient</dt>
                                    <dd class="mt-1 text-sm font-bold text-gray-900 dark:text-white">{{ award.recipient }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date Awarded</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(award.date_awarded) }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Category</dt>
                                    <dd class="mt-1">
                                        <span
                                            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                                            :class="{
                                                'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': award.category === 'individual',
                                                'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': award.category === 'organization',
                                                'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200':
                                                    award.category === 'department',
                                            }"
                                        >
                                            {{ award.category }}
                                        </span>
                                    </dd>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                                <dd class="mt-1 text-sm whitespace-pre-line text-gray-900 dark:text-gray-100">
                                    {{ award.description || 'No description provided.' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="space-y-4 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Metadata</h2>

                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(award.created_at) }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(award.updated_at) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Pencil, Undo2 } from 'lucide-vue-next';

const props = defineProps<{
    award: {
        id: number;
        title: string;
        description: string;
        recipient: string;
        date_awarded: string;
        category: string;
        image_url?: string;
        created_at: string;
        updated_at: string;
    };
}>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatRelativeDate = (date: string) => {
    const now = new Date();
    const past = new Date(date);
    const diffInDays = Math.floor((now.getTime() - past.getTime()) / (1000 * 60 * 60 * 24));

    if (diffInDays === 0) return 'today';
    if (diffInDays === 1) return 'yesterday';
    if (diffInDays < 7) return `${diffInDays} days ago`;
    if (diffInDays < 30) return `${Math.floor(diffInDays / 7)} weeks ago`;
    return `${Math.floor(diffInDays / 30)} months ago`;
};
</script>

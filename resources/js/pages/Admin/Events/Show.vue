<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Check, Clock, Copy, Edit, FileText, Globe, Image as ImageIcon, Share2 } from 'lucide-vue-next';
import { ref } from 'vue';

const event = usePage().props.event as any;
const copiedSlug = ref(false);

const statusOptions = [
    { value: 'draft', label: 'Draft', color: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' },
    { value: 'published', label: 'Published', color: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' },
    { value: 'archived', label: 'Archived', color: 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400' },
];

const getStatusColor = (status: string) => {
    return statusOptions.find((option) => option.value === status)?.color || statusOptions[0].color;
};

const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const copySlug = async () => {
    try {
        await navigator.clipboard.writeText(event.slug);
        copiedSlug.value = true;
        setTimeout(() => {
            copiedSlug.value = false;
        }, 2000);
    } catch {
        console.error('Failed to copy slug');
    }
};

// Set page title
document.title = `${event.title} - Event Details - Admin Dashboard`;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <Link
                        href="/admin/events"
                        class="inline-flex items-center gap-2 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Events
                    </Link>
                    <div>
                        <!-- Breadcrumbs -->
                        <nav class="mb-2 flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                            <Link href="/admin" class="hover:text-gray-700 dark:hover:text-gray-300">Dashboard</Link>
                            <span>/</span>
                            <Link href="/admin/events" class="hover:text-gray-700 dark:hover:text-gray-300">Events</Link>
                            <span>/</span>
                            <span class="text-gray-900 dark:text-white">{{ event.title }}</span>
                        </nav>

                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Event Details</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">View and manage event information</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <Link
                        :href="`/admin/events/${event.id}/edit`"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:focus:ring-offset-gray-800"
                    >
                        <Edit class="h-4 w-4" />
                        Edit Event
                    </Link>
                </div>
            </div>
        </template>

        <div class="mt-6 space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-800 dark:to-gray-700">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-indigo-600/10"></div>
                <div class="relative p-8">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="mb-4 flex items-center gap-3">
                                <span :class="['inline-flex items-center rounded-full px-3 py-1 text-sm font-medium', getStatusColor(event.status)]">
                                    {{ statusOptions.find((option) => option.value === event.status)?.label }}
                                </span>
                                <span class="text-sm text-gray-600 dark:text-gray-400"> ID: {{ event.id }} </span>
                            </div>
                            <h2 class="mb-3 text-3xl font-bold text-gray-900 dark:text-white">{{ event.title }}</h2>
                            <p v-if="event.excerpt" class="text-lg text-gray-700 dark:text-gray-300">{{ event.excerpt }}</p>
                        </div>
                        <div v-if="event.image" class="mt-6 lg:mt-0 lg:ml-8">
                            <div class="h-32 w-32 overflow-hidden rounded-lg shadow-lg">
                                <img :src="event.image_url" :alt="event.title" class="h-full w-full object-cover" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Event Details -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30">
                                <FileText class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Event Details</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Complete event description and information</p>
                            </div>
                        </div>
                        <div v-if="event.body" class="prose dark:prose-invert max-w-none" v-html="event.body"></div>
                        <div v-else class="rounded-lg bg-gray-50 p-4 text-center dark:bg-gray-700">
                            <FileText class="mx-auto h-8 w-8 text-gray-400" />
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No detailed description available.</p>
                        </div>
                    </div>

                    <!-- Event Description -->
                    <div
                        v-if="event.description"
                        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/30">
                                <FileText class="h-5 w-5 text-green-600 dark:text-green-400" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Additional Description</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Additional event information</p>
                            </div>
                        </div>
                        <div class="prose dark:prose-invert max-w-none" v-html="event.description"></div>
                    </div>

                    <!-- Event Image -->
                    <div v-if="event.image" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/30">
                                <ImageIcon class="h-5 w-5 text-green-600 dark:text-green-400" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Event Image</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Featured image for this event</p>
                            </div>
                        </div>
                        <div class="overflow-hidden rounded-lg">
                            <img :src="event.image_url" :alt="event.title" class="w-full object-cover" />
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Event Information -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900/30">
                                <Globe class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Event Information</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Basic event details</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">URL Slug</label>
                                <div class="mt-1 flex items-center gap-2">
                                    <code class="flex-1 rounded bg-gray-50 px-3 py-2 text-sm text-gray-900 dark:bg-gray-700 dark:text-white">{{
                                        event.slug
                                    }}</code>
                                    <button
                                        @click="copySlug"
                                        class="inline-flex items-center gap-1 rounded-md bg-gray-100 px-2 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500"
                                    >
                                        <Check v-if="copiedSlug" class="h-3 w-3 text-green-600" />
                                        <Copy v-else class="h-3 w-3" />
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                <div class="mt-1">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                            getStatusColor(event.status),
                                        ]"
                                    >
                                        {{ statusOptions.find((option) => option.value === event.status)?.label }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="event.location">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Location</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ event.location }}</p>
                            </div>
                            <div v-if="event.start_date">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Start Date</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(event.start_date) }}</p>
                            </div>
                            <div v-if="event.end_date">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">End Date</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(event.end_date) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Published At</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(event.published_at) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900/30">
                                <Clock class="h-5 w-5 text-orange-600 dark:text-orange-400" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Timestamps</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Event timeline</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Created</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(event.created_at) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Last Updated</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(event.updated_at) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100 dark:bg-indigo-900/30">
                                <Share2 class="h-5 w-5 text-indigo-600 dark:text-indigo-400" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Manage this event</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <Link
                                :href="`/admin/events/${event.id}/edit`"
                                class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                            >
                                <Edit class="h-4 w-4" />
                                Edit Event
                            </Link>
                            <Link
                                href="/admin/events"
                                class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                            >
                                <ArrowLeft class="h-4 w-4" />
                                Back to Events
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

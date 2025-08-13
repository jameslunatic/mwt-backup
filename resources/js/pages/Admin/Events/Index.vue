<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Calendar, Clock, Edit, Eye, Filter, MapPin, Plus, Search, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const events = usePage().props.events as any;
const searchQuery = ref('');
const statusFilter = ref('all');
const showDeleteModal = ref(false);
const eventToDelete = ref<any>(null);

// Filter events based on search and status
const filteredEvents = computed(() => {
    let filtered = events.data || [];

    if (searchQuery.value) {
        filtered = filtered.filter((event: any) => event.title.toLowerCase().includes(searchQuery.value.toLowerCase()));
    }

    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((event: any) => event.status === statusFilter.value);
    }

    return filtered;
});

const getStatusColor = (status: string) => {
    switch (status?.toLowerCase()) {
        case 'published':
            return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400';
        case 'draft':
            return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400';
        case 'archived':
            return 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400';
        default:
            return 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400';
    }
};

const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const confirmDelete = (event: any) => {
    eventToDelete.value = event;
    showDeleteModal.value = true;
};

const deleteEvent = () => {
    if (eventToDelete.value) {
        router.delete(`/admin/events/${eventToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                eventToDelete.value = null;
                // Force a page refresh to update the list
                window.location.reload();
            },
            onError: () => {
                showDeleteModal.value = false;
                eventToDelete.value = null;
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    eventToDelete.value = null;
};

// Set page title
document.title = 'Events - Admin Dashboard';
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <!-- Breadcrumbs -->
                    <nav class="mb-2 flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                        <Link href="/admin" class="hover:text-gray-700 dark:hover:text-gray-300">Dashboard</Link>
                        <span>/</span>
                        <span class="text-gray-900 dark:text-white">Events</span>
                    </nav>

                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Events</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your municipality events and announcements</p>
                </div>
                <Link
                    href="/admin/events/create"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-5 w-5" />
                    Create New Event
                </Link>
            </div>
        </template>

        <div class="mt-6 space-y-6">
            <!-- Search and Filters -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative max-w-md flex-1">
                    <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search events..."
                        class="w-full rounded-lg border border-gray-300 bg-white py-2 pr-4 pl-10 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                    />
                </div>
                <div class="flex items-center gap-2">
                    <Filter class="h-4 w-4 text-gray-400" />
                    <select
                        v-model="statusFilter"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-blue-400"
                    >
                        <option value="all">All Status</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
            </div>

        <!-- Events Grid -->
        <div class="space-y-4">
            <template v-if="filteredEvents.length === 0">
                <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 py-12 dark:border-gray-600 dark:bg-gray-800">
                    <Calendar class="mb-4 h-12 w-12 text-gray-400" />
                    <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No events found</h3>
                    <p class="mb-4 text-center text-gray-600 dark:text-gray-400">
                        {{ searchQuery || statusFilter !== 'all' ? 'Try adjusting your search or filters.' : 'Get started by creating your first event.' }}
                    </p>
                    <Link
                        href="/admin/events/create"
                        class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Plus class="h-4 w-4" />
                        Create First Event
                    </Link>
                </div>
            </template>
            
            <template v-else>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="event in filteredEvents"
                        :key="event.id"
                        class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <!-- Event Image Placeholder -->
                        <div class="aspect-video bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-blue-900 dark:to-indigo-900 flex items-center justify-center">
                            <Calendar class="h-12 w-12 text-blue-400 dark:text-blue-500" />
                        </div>
                        
                        <!-- Event Content -->
                        <div class="p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        getStatusColor(event.status)
                                    ]"
                                >
                                    <component :is="getStatusIcon(event.status)" class="h-3 w-3" />
                                    {{ event.status.charAt(0).toUpperCase() + event.status.slice(1) }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ formatDate(event.published_at || event.created_at) }}
                                </span>
                            </div>
                            
                            <h3 class="mb-2 text-lg font-semibold text-gray-900 line-clamp-2 dark:text-white">
                                {{ event.title }}
                            </h3>
                            <p v-if="event.description" class="mt-1 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">
                                {{ event.description }}
                            </p>
                        </div>

                        <!-- Event Details -->
                        <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <div v-if="event.start_date" class="flex items-center gap-2">
                                <Calendar class="h-4 w-4" />
                                <span>{{ formatDate(event.start_date) }}</span>
                            </div>
                            <div v-if="event.end_date" class="flex items-center gap-2">
                                <Clock class="h-4 w-4" />
                                <span>{{ formatDate(event.end_date) }}</span>
                            </div>
                            <div v-if="event.location" class="flex items-center gap-2">
                                <MapPin class="h-4 w-4" />
                                <span class="line-clamp-1">{{ event.location }}</span>
                            </div>
                        </div>

                        <!-- Published Date -->
                        <div class="border-t border-gray-100 pt-2 dark:border-gray-700">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Published: {{ formatDate(event.published_at) }}</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 transition-opacity group-hover:opacity-100">
                        <div class="flex items-center gap-2">
                            <Link
                                :href="`/admin/events/${event.id}/edit`"
                                class="inline-flex items-center gap-1 rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-blue-700"
                            >
                                <Edit class="h-3 w-3" />
                                Edit
                            </Link>
                            <Link
                                :href="`/admin/events/${event.id}`"
                                class="inline-flex items-center gap-1 rounded-md bg-gray-600 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-gray-700"
                            >
                                <Eye class="h-3 w-3" />
                                View
                            </Link>
                            <button
                                @click="confirmDelete(event)"
                                class="inline-flex items-center gap-1 rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-red-700"
                            >
                                <Trash2 class="h-3 w-3" />
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="filteredEvents.length === 0" class="py-12 text-center">
                <div class="mx-auto h-12 w-12 text-gray-400">
                    <Calendar class="h-12 w-12" />
                </div>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No events found</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{
                        searchQuery || statusFilter !== 'all' ? 'Try adjusting your search or filters.' : 'Get started by creating your first event.'
                    }}
                </p>
                <div class="mt-6">
                    <Link
                        href="/admin/events/create"
                        class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                    >
                        <Plus class="h-4 w-4" />
                        Create Event
                    </Link>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="events.links && events.links.length > 3" class="flex items-center justify-center">
                <nav class="flex items-center gap-1">
                    <Link
                        v-for="link in events.links"
                        :key="link.url"
                        :href="link.url || '#'"
                        :class="[
                            'inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors',
                            link.active ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700',
                        ]"
                    >
                        <span v-html="link.label"></span>
                    </Link>
                </nav>
            </div>
        </div>

        <!-- Floating Action Button for Mobile -->
        <div class="fixed right-6 bottom-6 z-50 sm:hidden">
            <Link
                href="/admin/events/create"
                class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg transition-all hover:bg-blue-700 hover:shadow-xl focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:focus:ring-offset-gray-800"
            >
                <Plus class="h-8 w-8" />
            </Link>
        </div>

        <!-- Floating Action Button for Desktop (if header button is hidden) -->
        <div class="fixed right-6 bottom-6 z-50 hidden lg:block">
            <Link
                href="/admin/events/create"
                class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg transition-all hover:bg-blue-700 hover:shadow-xl focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:focus:ring-offset-gray-800"
            >
                <Plus class="h-6 w-6" />
            </Link>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                        <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Event</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Are you sure you want to delete "{{ eventToDelete?.title }}"?</p>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button
                        @click="cancelDelete"
                        class="flex-1 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="deleteEvent"
                        class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-1 {
    overflow: hidden;
    display: -webkit-box;
    
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1;
}

.line-clamp-2 {
    display: -webkit-box;
    
    -webkit-box-orient: vertical;
    overflow: hidden;
    display: -webkit-box;
    
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}
</style>

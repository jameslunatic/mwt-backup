<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { 
    Calendar, 
    Clock, 
    Edit, 
    Eye, 
    Filter, 
    MapPin, 
    Plus, 
    Search, 
    Trash2,
    TrendingUp,
    Users,
    FileText,
    AlertCircle,
    CheckCircle,
    XCircle
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const events = usePage().props.events as any;
const searchQuery = ref('');
const statusFilter = ref('all');
const sortBy = ref('latest');
const showDeleteModal = ref(false);
const eventToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Events Management', href: '#' },
];

// Filter and sort events
const filteredEvents = computed(() => {
    let filtered = events.data || [];

    // Search filter
    if (searchQuery.value) {
        filtered = filtered.filter((event: any) => 
            event.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            event.description?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            event.location?.toLowerCase().includes(searchQuery.value.toLowerCase())
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((event: any) => event.status === statusFilter.value);
    }

    // Sort
    filtered.sort((a: any, b: any) => {
        if (sortBy.value === 'latest') {
            return new Date(b.start_date || b.created_at).getTime() - new Date(a.start_date || a.created_at).getTime();
        } else if (sortBy.value === 'oldest') {
            return new Date(a.start_date || a.created_at).getTime() - new Date(b.start_date || b.created_at).getTime();
        } else if (sortBy.value === 'title') {
            return a.title.localeCompare(b.title);
        } else if (sortBy.value === 'location') {
            return (a.location || '').localeCompare(b.location || '');
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = events.data?.length || 0;
    const published = events.data?.filter((event: any) => event.status === 'published').length || 0;
    const draft = events.data?.filter((event: any) => event.status === 'draft').length || 0;
    const archived = events.data?.filter((event: any) => event.status === 'archived').length || 0;
    
    return { total, published, draft, archived };
});

const getStatusColor = (status: string) => {
    switch (status?.toLowerCase()) {
        case 'published':
            return 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700';
        case 'draft':
            return 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700';
        case 'archived':
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
    }
};

const getStatusIcon = (status: string) => {
    switch (status?.toLowerCase()) {
        case 'published':
            return CheckCircle;
        case 'draft':
            return AlertCircle;
        case 'archived':
            return XCircle;
        default:
            return AlertCircle;
    }
};

const formatDate = (dateString: string) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatTimeRange = (startDate: string, endDate: string) => {
    if (!startDate) return '-';
    
    const start = new Date(startDate);
    const end = endDate ? new Date(endDate) : null;
    
    const startFormatted = start.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    if (!end) return startFormatted;
    
    const endFormatted = end.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    return `${startFormatted} - ${endFormatted}`;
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

const cleanLabel = (label: string): string => {
    const text = label
        .replace(/&laquo;|«/gi, 'Previous')
        .replace(/&raquo;|»/gi, 'Next')
        .replace(/<[^>]*>/g, '')
        .replace(/\b(Previous|Next)\b.*\b\1\b/i, '$1')
        .trim();
    return text;
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Events Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage and organize municipality events and community activities</p>
                </div>
                <Link
                    href="/admin/events/create"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-4 w-4" />
                    Add Event
                </Link>
            </div>
        </template>

        <!-- Statistics Cards -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Calendar class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Events</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.total }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <TrendingUp class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Published</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.published }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-yellow-100 p-2 dark:bg-yellow-900">
                        <AlertCircle class="h-5 w-5 text-yellow-600 dark:text-yellow-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Drafts</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.draft }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-gray-100 p-2 dark:bg-gray-700">
                        <XCircle class="h-5 w-5 text-gray-600 dark:text-gray-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Archived</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.archived }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-1 items-center gap-4">
                    <div class="relative flex-1 max-w-md">
                        <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search events by title, description, or location..."
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 pl-10 pr-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <Filter class="h-4 w-4 text-gray-400" />
                        <select
                            v-model="statusFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="all">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Sort by:</span>
                    <select
                        v-model="sortBy"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    >
                        <option value="latest">Latest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="title">Title A-Z</option>
                        <option value="location">Location A-Z</option>
                    </select>
                </div>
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
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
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
                            
                            <p v-if="event.description" class="mb-4 text-sm text-gray-600 line-clamp-3 dark:text-gray-400">
                                {{ event.description }}
                            </p>
                            
                            <!-- Event Details -->
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                <div v-if="event.start_date" class="flex items-center gap-2">
                                    <Calendar class="h-4 w-4" />
                                    <span>{{ formatTimeRange(event.start_date, event.end_date) }}</span>
                                </div>
                                <div v-if="event.location" class="flex items-center gap-2">
                                    <MapPin class="h-4 w-4" />
                                    <span class="line-clamp-1">{{ event.location }}</span>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-3">
                                <div class="flex items-center gap-1">
                                    <Link
                                        :href="`/admin/events/${event.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900"
                                    >
                                        <Edit class="h-3 w-3" />
                                        Edit
                                    </Link>
                                    <Link
                                        :href="`/admin/events/${event.id}`"
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-green-600 transition-colors hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900"
                                    >
                                        <Eye class="h-3 w-3" />
                                        View
                                    </Link>
                                </div>
                                
                                <button
                                    @click="confirmDelete(event)"
                                    class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900"
                                >
                                    <Trash2 class="h-3 w-3" />
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div v-if="events.links && events.links.length > 3" class="mt-8 flex justify-center">
                    <nav class="flex items-center gap-1">
                        <Link
                            v-for="link in events.links"
                            :key="link.url"
                            :href="link.url || '#'"
                            :class="[
                                'inline-flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors',
                                link.active
                                    ? 'bg-blue-600 text-white dark:bg-blue-500'
                                    : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700',
                                !link.url ? 'pointer-events-none opacity-50' : ''
                            ]"
                        >
                            {{ cleanLabel(link.label) }}
                        </Link>
                    </nav>
                </div>
            </template>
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
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Are you sure you want to delete "{{ eventToDelete?.title }}"? This action cannot be undone.
                        </p>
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
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

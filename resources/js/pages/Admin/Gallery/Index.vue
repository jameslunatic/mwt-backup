<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { 
    Image, 
    Edit, 
    Eye, 
    Filter, 
    Plus, 
    Search, 
    Trash2,
    TrendingUp,
    AlertCircle,
    CheckCircle,
    XCircle,
    Calendar,
    FileText
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const galleries = usePage().props.galleries as any;
const searchQuery = ref('');
const statusFilter = ref('all');
const sortBy = ref('latest');
const showDeleteModal = ref(false);
const galleryToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Gallery Management', href: '#' },
];

// Filter and sort galleries
const filteredGalleries = computed(() => {
    let filtered = galleries.data || [];

    // Search filter
    if (searchQuery.value) {
        filtered = filtered.filter((gallery: any) => 
            gallery.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            gallery.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
        );
    }

    // Status filter
    if (statusFilter.value !== 'all') {
        filtered = filtered.filter((gallery: any) => gallery.status === statusFilter.value);
    }

    // Sort
    filtered.sort((a: any, b: any) => {
        if (sortBy.value === 'latest') {
            return new Date(b.published_at || b.created_at).getTime() - new Date(a.published_at || a.created_at).getTime();
        } else if (sortBy.value === 'oldest') {
            return new Date(a.published_at || a.created_at).getTime() - new Date(b.published_at || b.created_at).getTime();
        } else if (sortBy.value === 'title') {
            return a.title.localeCompare(b.title);
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = galleries.data?.length || 0;
    const published = galleries.data?.filter((gallery: any) => gallery.status === 'published').length || 0;
    const draft = galleries.data?.filter((gallery: any) => gallery.status === 'draft').length || 0;
    const archived = galleries.data?.filter((gallery: any) => gallery.status === 'archived').length || 0;
    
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

const confirmDelete = (gallery: any) => {
    galleryToDelete.value = gallery;
    showDeleteModal.value = true;
};

const deleteGallery = () => {
    if (galleryToDelete.value) {
        router.delete(`/admin/gallery/${galleryToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                galleryToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                galleryToDelete.value = null;
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    galleryToDelete.value = null;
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

// Helper method to get the correct image URL
const getImageUrl = (path: string | null): string => {
    if (!path) return '';
    // If the shits already a full URL, return as is
    if (path.startsWith('http') || path.startsWith('https') || path.startsWith('data:')) {
        return path;
    }
    // If the shit starts with /, ensure it's properly prefixed with the base URL
    if (path.startsWith('/')) {
        return path;
    }
    // Otherwise the shit, assume it's a relative path from the public directory
    return `/${path.replace(/^\//, '')}`;
};

// Handle image loading errors
const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement;
    // Set a fallback image or hide the image
    img.style.display = 'none';
    // You could also set a placeholder image here if desired
    // img.src = '/images/placeholder-image.jpg';
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Gallery Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage and organize your municipality's photo gallery</p>
                </div>
                <div class="flex items-center gap-3">
                    <Link
                        href="/admin/albums/create"
                        class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-green-600 px-4 py-2 text-white transition-all hover:bg-green-700 hover:shadow-lg dark:bg-green-500 dark:hover:bg-green-600"
                    >
                        <Plus class="h-4 w-4" />
                        Create Album
                    </Link>
                    <Link
                        href="/admin/gallery/create"
                        class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Plus class="h-4 w-4" />
                        Add Image
                    </Link>
                </div>
            </div>
        </template>

        <!-- Statistics Cards -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Image class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Images</p>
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
                            placeholder="Search images by title or description..."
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
                    </select>
                </div>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="space-y-4">
            <template v-if="filteredGalleries.length === 0">
                <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 py-12 dark:border-gray-600 dark:bg-gray-800">
                    <Image class="mb-4 h-12 w-12 text-gray-400" />
                    <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No gallery images found</h3>
                    <p class="mb-4 text-center text-gray-600 dark:text-gray-400">
                        {{ searchQuery || statusFilter !== 'all' ? 'Try adjusting your search or filters.' : 'Get started by adding your first gallery image.' }}
                    </p>
                    <Link
                        href="/admin/gallery/create"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Plus class="h-4 w-4" />
                        Add First Image
                    </Link>
                </div>
            </template>
            
            <template v-else>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <div
                        v-for="gallery in filteredGalleries"
                        :key="gallery.id"
                        class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <!-- Images Grid -->
                        <div class="relative aspect-square overflow-hidden">
                            <!-- Main Image -->
                            <div v-if="gallery.image" class="h-full w-full">
                                <img
                                    :src="getImageUrl(gallery.image)"
                                    :alt="gallery.title"
                                    class="h-full w-full object-cover transition-transform group-hover:scale-105"
                                    @error="handleImageError"
                                />
                                <!-- Image Count Badge -->
                                <div v-if="gallery.images && gallery.images.length > 0" class="absolute right-2 top-2 rounded-full bg-black/60 px-2 py-1 text-xs font-medium text-white backdrop-blur-sm">
                                    +{{ gallery.images.length }} more
                                </div>
                            </div>
                            <!-- Additional Images Grid -->
                            <div v-else-if="gallery.images && gallery.images.length > 0" class="grid h-full w-full grid-cols-2 grid-rows-2 gap-1">
                                <div 
                                    v-for="(img, index) in gallery.images.slice(0, 4)" 
                                    :key="index"
                                    class="relative overflow-hidden"
                                >
                                    <img
                                        :src="img"
                                        :alt="`${gallery.title} ${index + 1}`"
                                        class="h-full w-full object-cover"
                                    />
                                    <!-- Show remaining images count -->
                                    <div v-if="index === 3 && gallery.images.length > 4" class="absolute inset-0 flex items-center justify-center bg-black/50 text-white">
                                        +{{ gallery.images.length - 4 }} more
                                    </div>
                                </div>
                            </div>
                            <!-- Fallback when no images -->
                            <div v-else class="flex h-full w-full items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800">
                                <Image class="h-12 w-12 text-gray-400" />
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        getStatusColor(gallery.status)
                                    ]"
                                >
                                    <component :is="getStatusIcon(gallery.status)" class="h-3 w-3" />
                                    {{ gallery.status.charAt(0).toUpperCase() + gallery.status.slice(1) }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ formatDate(gallery.published_at || gallery.created_at) }}
                                </span>
                            </div>
                            
                            <h3 class="mb-2 text-lg font-semibold text-gray-900 line-clamp-2 dark:text-white">
                                {{ gallery.title }}
                            </h3>
                            
                            <p v-if="gallery.description" class="mb-4 text-sm text-gray-600 line-clamp-3 dark:text-gray-400">
                                {{ gallery.description }}
                            </p>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-3">
                                <div class="flex items-center gap-1">
                                    <Link
                                        :href="`/admin/gallery/${gallery.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900"
                                    >
                                        <Edit class="h-3 w-3" />
                                        Edit
                                    </Link>
                                    <Link
                                        :href="`/admin/gallery/${gallery.id}`"
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-green-600 transition-colors hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900"
                                    >
                                        <Eye class="h-3 w-3" />
                                        View
                                    </Link>
                                </div>
                                
                                <button
                                    @click="confirmDelete(gallery)"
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
                <div v-if="galleries.links && galleries.links.length > 3" class="mt-8 flex justify-center">
                    <nav class="flex items-center gap-1">
                <Link
                    v-for="link in galleries.links"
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
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Gallery Image</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Are you sure you want to delete "{{ galleryToDelete?.title }}"? This action cannot be undone.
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
                        @click="deleteGallery"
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
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    line-clamp: 2;
    display: -webkit-box;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    line-clamp: 3;
    display: -webkit-box;
    overflow: hidden;
}
</style>

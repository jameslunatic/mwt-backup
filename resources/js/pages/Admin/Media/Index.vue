<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { 
    Plus, 
    Search, 
    Filter, 
    Image, 
    FileText,
    Video,
    Music,
    Archive,
    Edit,
    Eye,
    Trash2,
    Calendar,
    Download,
    Copy,
    HardDrive
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const media = usePage().props.media as any;
const search = ref('');
const typeFilter = ref('all');
const sortBy = ref('latest');
const showDeleteModal = ref(false);
const mediaToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Media Management', href: '#' },
];

// Filter and sort media
const filteredMedia = computed(() => {
    let filtered = media.data || [];

    // Search filter
    if (search.value) {
        filtered = filtered.filter((item: any) => 
            item.filename.toLowerCase().includes(search.value.toLowerCase()) ||
            item.alt_text?.toLowerCase().includes(search.value.toLowerCase())
        );
    }

    // Type filter
    if (typeFilter.value !== 'all') {
        filtered = filtered.filter((item: any) => {
            const itemType = getFileType(item.filename);
            return itemType === typeFilter.value;
        });
    }

    // Sort
    filtered.sort((a: any, b: any) => {
        if (sortBy.value === 'latest') {
            return new Date(b.created_at).getTime() - new Date(a.created_at).getTime();
        } else if (sortBy.value === 'oldest') {
            return new Date(a.created_at).getTime() - new Date(b.created_at).getTime();
        } else if (sortBy.value === 'name') {
            return a.filename.localeCompare(b.filename);
        } else if (sortBy.value === 'size') {
            return (b.size || 0) - (a.size || 0);
        }
        return 0;
    });

    return filtered;
});

// Statistics
const stats = computed(() => {
    const total = media.data?.length || 0;
    const images = media.data?.filter((item: any) => getFileType(item.filename) === 'image').length || 0;
    const documents = media.data?.filter((item: any) => getFileType(item.filename) === 'document').length || 0;
    const videos = media.data?.filter((item: any) => getFileType(item.filename) === 'video').length || 0;
    
    return { total, images, documents, videos };
});

function getFileType(filename: string) {
    if (!filename) return 'document';
    const ext = filename.split('.').pop()?.toLowerCase();
    
    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'].includes(ext || '')) {
        return 'image';
    } else if (['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'].includes(ext || '')) {
        return 'video';
    } else if (['mp3', 'wav', 'ogg', 'flac'].includes(ext || '')) {
        return 'audio';
    } else if (['zip', 'rar', '7z', 'tar', 'gz'].includes(ext || '')) {
        return 'archive';
    }
    return 'document';
}

function getFileIcon(filename: string) {
    const type = getFileType(filename);
    switch (type) {
        case 'image':
            return Image;
        case 'video':
            return Video;
        case 'audio':
            return Music;
        case 'archive':
            return Archive;
        default:
            return FileText;
    }
}

function getFileTypeColor(type: string) {
    switch (type) {
        case 'image':
            return 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:border-blue-700';
        case 'video':
            return 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-900 dark:text-purple-200 dark:border-purple-700';
        case 'audio':
            return 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700';
        case 'archive':
            return 'bg-orange-100 text-orange-800 border-orange-200 dark:bg-orange-900 dark:text-orange-200 dark:border-orange-700';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700';
    }
}

function formatFileSize(bytes: number) {
    if (!bytes) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function formatDate(dateString: string) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function cleanLabel(label: string): string {
    const text = label
        .replace(/&laquo;|«/gi, 'Previous')
        .replace(/&raquo;|»/gi, 'Next')
        .replace(/<[^>]*>/g, '')
        .replace(/\b(Previous|Next)\b.*\b\1\b/i, '$1')
        .trim();
    return text;
}

const confirmDelete = (mediaItem: any) => {
    mediaToDelete.value = mediaItem;
    showDeleteModal.value = true;
};

const deleteMedia = () => {
    if (mediaToDelete.value) {
        router.delete(`/admin/media/${mediaToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                // Remove deleted media from local media list
                const index = media.data.findIndex((item: any) => item.id === mediaToDelete.value.id);
                if (index !== -1) {
                    media.data.splice(index, 1);
                }
                mediaToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                mediaToDelete.value = null;
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    mediaToDelete.value = null;
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Media Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage uploaded files and media assets</p>
                </div>
                <Link
                    href="/admin/media/upload"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-4 w-4" />
                    Upload Media
                </Link>
            </div>
        </template>

        <!-- Statistics Cards -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <HardDrive class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Files</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.total }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Image class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Images</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.images }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <FileText class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Documents</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.documents }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <Video class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Videos</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stats.videos }}</p>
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
                            v-model="search"
                            type="text"
                            placeholder="Search files by name or description..."
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 pl-10 pr-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <Filter class="h-4 w-4 text-gray-400" />
                        <select
                            v-model="typeFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="all">All Types</option>
                            <option value="image">Images</option>
                            <option value="video">Videos</option>
                            <option value="audio">Audio</option>
                            <option value="document">Documents</option>
                            <option value="archive">Archives</option>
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
                        <option value="name">Name A-Z</option>
                        <option value="size">Size (Largest)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Media Grid -->
        <div class="space-y-4">
            <template v-if="filteredMedia.length === 0">
                <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 py-12 dark:border-gray-600 dark:bg-gray-800">
                    <HardDrive class="mb-4 h-12 w-12 text-gray-400" />
                    <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No media files found</h3>
                    <p class="mb-4 text-center text-gray-600 dark:text-gray-400">
                        {{ search || typeFilter !== 'all' ? 'Try adjusting your search or filters.' : 'Get started by uploading your first media file.' }}
                    </p>
                    <Link
                        href="/admin/media/upload"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Plus class="h-4 w-4" />
                        Upload First File
                    </Link>
                </div>
            </template>
            
            <template v-else>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <div
                        v-for="mediaItem in filteredMedia"
                        :key="mediaItem.id"
                        class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <!-- Media Preview -->
                        <div class="aspect-square overflow-hidden bg-gray-100 dark:bg-gray-700">
                            <img
                                v-if="getFileType(mediaItem.filename) === 'image'"
                                :src="mediaItem.url"
                                :alt="mediaItem.alt_text || mediaItem.filename"
                                class="h-full w-full object-cover transition-transform group-hover:scale-105"
                            />
                            <div v-else class="flex h-full w-full items-center justify-center">
                                <component :is="getFileIcon(mediaItem.filename)" class="h-12 w-12 text-gray-400" />
                            </div>
                        </div>
                        
                        <!-- Media Info -->
                        <div class="p-4">
                            <div class="mb-2 flex items-center justify-between">
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-xs font-medium',
                                        getFileTypeColor(getFileType(mediaItem.filename))
                                    ]"
                                >
                                    <component :is="getFileIcon(mediaItem.filename)" class="h-3 w-3" />
                                    {{ getFileType(mediaItem.filename).charAt(0).toUpperCase() + getFileType(mediaItem.filename).slice(1) }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ formatDate(mediaItem.created_at) }}
                                </span>
                            </div>
                            
                            <h3 class="mb-2 text-sm font-semibold text-gray-900 line-clamp-2 dark:text-white">
                                {{ mediaItem.filename }}
                            </h3>
                            
                            <p v-if="mediaItem.alt_text" class="mb-3 text-xs text-gray-600 line-clamp-2 dark:text-gray-400">
                                {{ mediaItem.alt_text }}
                            </p>
                            
                            <!-- File Details -->
                            <div class="space-y-1 text-xs text-gray-600 dark:text-gray-400">
                                <div class="flex items-center justify-between">
                                    <span>Size:</span>
                                    <span>{{ formatFileSize(mediaItem.size) }}</span>
                                </div>
                                <div v-if="mediaItem.dimensions" class="flex items-center justify-between">
                                    <span>Dimensions:</span>
                                    <span>{{ mediaItem.dimensions }}</span>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="mt-3 flex items-center justify-between">
                                <div class="flex items-center gap-1">
                                    <Link
                                        :href="`/admin/media/${mediaItem.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900"
                                    >
                                        <Edit class="h-3 w-3" />
                                        Edit
                                    </Link>
                                    <Link
                                        :href="`/admin/media/${mediaItem.id}`"
                                        class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-green-600 transition-colors hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-900"
                                    >
                                        <Eye class="h-3 w-3" />
                                        View
                                    </Link>
                                </div>
                                
                                <button
                                    @click="confirmDelete(mediaItem)"
                                    class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900"
                                >
                                    <Trash2 class="h-3 w-3" />
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div v-if="media.links && media.links.length > 3" class="mt-8 flex justify-center">
                    <nav class="flex items-center gap-1">
                        <Link
                            v-for="link in media.links"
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
    </AppLayout>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Media File</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Are you sure you want to delete "{{ mediaToDelete?.filename }}"? This action cannot be undone.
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
                    @click="deleteMedia"
                    class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

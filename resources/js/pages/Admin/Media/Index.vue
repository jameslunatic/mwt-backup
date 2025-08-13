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
    <AppLayout>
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
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Preview</th>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Type</th>
                        <th class="border px-4 py-2">Uploaded By</th>
                        <th class="border px-4 py-2">Uploaded At</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in media.data" :key="item.id">
                        <td class="border px-4 py-2">
                            <img v-if="item.type === 'image'" :src="item.file" alt="preview" class="h-12 w-12 rounded object-cover" />
                            <span v-else class="text-xs">{{ item.type }}</span>
                        </td>
                        <td class="border px-4 py-2">{{ item.title }}</td>
                        <td class="border px-4 py-2">{{ item.type }}</td>
                        <td class="border px-4 py-2">{{ item.uploaded_by_name }}</td>
                        <td class="border px-4 py-2">{{ item.uploaded_at ? new Date(item.uploaded_at).toLocaleString() : '-' }}</td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/media/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <form :action="`/admin/media/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    @click="confirmDelete(mediaItem)"
                                    class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900"
                                >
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

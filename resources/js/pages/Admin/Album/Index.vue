<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Eye, ArrowLeft } from 'lucide-vue-next';
import { ref } from 'vue';

interface Album {
    id: number;
    title: string;
    cover_image?: string;
    status: 'draft' | 'published' | 'archived';
    created_at: string;
    images_count?: number;
}

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Albums', href: '#' },
];

const props = defineProps({
    albums: {
        type: Object,
        required: true,
    },
});

const deleteAlbum = (album: Album) => {
    if (confirm('Are you sure you want to delete this album? This action cannot be undone.')) {
        router.delete(route('admin.albums.destroy', album.id), {
            onSuccess: () => {
                // The page will automatically refresh due to Inertia's default behavior
            },
            onError: (errors) => {
                console.error('Error deleting album:', errors);
            },
        });
    }
};

// Handle different image URL formats
const getImageUrl = (imagePath: string | null): string => {
    if (!imagePath) return '';
    
    // If it's already a full URL, return as is
    if (imagePath.startsWith('http') || imagePath.startsWith('//')) {
        return imagePath;
    }
    
    // Remove any leading slashes to avoid double slashes
    const cleanPath = imagePath.replace(/^\/+/, '');
    
    // Check if the path already includes 'storage'
    if (cleanPath.includes('storage/')) {
        return `/${cleanPath}`;
    }
    
    // Default to storage path
    return `/storage/${cleanPath}`;
};

const handleImageLoad = (event: Event) => {
    const img = event.target as HTMLImageElement;
    console.log('Image loaded successfully:', {
        src: img.src,
        naturalWidth: img.naturalWidth,
        naturalHeight: img.naturalHeight
    });
};

const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement;
    console.error('Image failed to load:', {
        src: img.src,
        currentSrc: img.currentSrc,
        complete: img.complete,
        naturalWidth: img.naturalWidth,
        naturalHeight: img.naturalHeight,
        attemptedUrl: img.getAttribute('src')
    });
    
    img.style.display = 'none';
    
    // Only add placeholder if one doesn't already exist
    if (!img.parentNode?.querySelector('.image-placeholder')) {
        const placeholder = document.createElement('div');
        placeholder.className = 'image-placeholder h-full w-full flex items-center justify-center bg-gray-100 dark:bg-gray-700 text-gray-400 text-xs p-1 text-center';
        placeholder.innerHTML = 'Image not found';
        img.parentNode?.insertBefore(placeholder, img);
    }
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <Link 
                        href="/admin/gallery" 
                        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Gallery
                    </Link>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Album Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your photo albums</p>
                </div>
                <Link
                    href="/admin/albums/create"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-4 w-4" />
                    Create Album
                </Link>
            </div>
        </template>

        <div class="overflow-hidden bg-white shadow sm:rounded-lg dark:bg-gray-800">
    <div v-if="albums.data.length === 0" class="p-6 text-center">
        <p class="text-gray-600 dark:text-gray-400">No albums found. Create your first album to get started.</p>
    </div>
    <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Cover
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Title
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Created
                    </th>
                    <th scope="col" class="relative px-6 py-3">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                <tr v-for="album in albums.data" :key="album.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex-shrink-0 h-10 w-10">
                            <img 
                                v-if="album.cover_image" 
                                class="h-10 w-10 rounded-md object-cover" 
                                :src="getImageUrl(album.cover_image)" 
                                :alt="album.title"
                                @error="handleImageError"
                                @load="handleImageLoad"
                            />
                            <div v-else class="h-10 w-10 rounded-md bg-gray-200 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ album.title }}
                        </div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            {{ album.images_count || 0 }} photos
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span :class="{
                            'px-2 inline-flex text-xs leading-5 font-semibold rounded-full': true,
                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': album.status === 'published',
                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': album.status === 'draft',
                            'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': album.status === 'archived',
                        }">
                            {{ album.status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                        {{ new Date(album.created_at).toLocaleDateString() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center space-x-3 justify-end">
                            <Link 
                                :href="route('admin.albums.show', album.id)" 
                                class="p-1.5 rounded-md text-blue-600 hover:bg-blue-50 hover:text-blue-700 dark:text-blue-400 dark:hover:bg-gray-700 dark:hover:text-blue-300"
                                title="View album"
                            >
                                <Eye class="h-4 w-4" />
                            </Link>
                            <Link 
                                :href="route('admin.albums.edit', album.id)" 
                                class="p-1.5 rounded-md text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700 dark:text-indigo-400 dark:hover:bg-gray-700 dark:hover:text-indigo-300"
                                title="Edit album"
                            >
                                <Pencil class="h-4 w-4" />
                            </Link>
                            <button 
                                @click.stop.prevent="deleteAlbum(album)" 
                                class="p-1.5 rounded-md text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-gray-700 dark:hover:text-red-300"
                                title="Delete album"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div v-if="albums.last_page > 1" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-gray-400">
                Showing <span class="font-medium">{{ albums.from || 0 }}</span> to <span class="font-medium">{{ albums.to || 0 }}</span> of <span class="font-medium">{{ albums.total }}</span> albums
            </div>
            <div class="flex space-x-2">
                <Link 
                    v-if="albums.prev_page_url" 
                    :href="albums.prev_page_url" 
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    preserve-scroll
                >
                    Previous
                </Link>
                <Link 
                    v-if="albums.next_page_url" 
                    :href="albums.next_page_url" 
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    preserve-scroll
                >
                    Next
                </Link>
            </div>
        </div>
    </div>
</div>
    </AppLayout>
</template>
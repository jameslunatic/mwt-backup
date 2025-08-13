<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface GalleryItem {
    id: number;
    title: string;
    slug: string;
    description?: string;
    image?: string;
    published_at?: string | null;
    status: string;
    created_at: string;
    updated_at: string;
    album_id?: number;
    album?: {
        id: number;
        title: string;
    };
}

// Get gallery data from Inertia page props
const page = usePage();
const gallery = computed<GalleryItem>(() => (page.props as any).gallery);
const isLoading = ref(false);
const error = ref<string | null>(null);

// Handle image loading errors
const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement;
    console.error('Failed to load image:', img.src);
    img.style.display = 'none';
    
    // Create error message element if it doesn't exist
    if (!img.nextElementSibling?.classList.contains('image-error')) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'image-error mt-2 text-sm text-red-500';
        errorDiv.textContent = 'Failed to load image';
        img.parentNode?.insertBefore(errorDiv, img.nextSibling);
    }
};

// Format date for display
const formatDate = (dateString: string | undefined | null): string => {
    if (!dateString) return 'Not set';
    return new Date(dateString).toLocaleString();
};
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Gallery Image Details</h1>
                <Link href="/admin/gallery" class="text-blue-600 hover:underline">Back to Gallery</Link>
            </div>
        </template>

        <!-- Loading State -->
        <div v-if="isLoading" class="flex justify-center p-8">
            <div class="text-gray-600">Loading gallery item...</div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="mx-auto mt-8 max-w-xl rounded bg-red-50 p-8 text-red-600 shadow">
            <p class="mb-4">{{ error }}</p>
            <Link 
                href="#" 
                @click="$inertia.reload()"
                class="inline-block rounded bg-red-100 px-4 py-2 text-red-700 hover:bg-red-200"
            >
                Refresh Page
            </Link>
        </div>

        <!-- Content -->
        <div v-else-if="gallery" class="mx-auto mt-8 max-w-3xl rounded bg-white p-8 shadow">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Image Section -->
                <div class="space-y-4">
                    <div class="rounded-lg border bg-gray-50 p-4">
                        <div v-if="gallery.image" class="relative">
                            <img 
                                :src="gallery.image.startsWith('http') ? gallery.image : `/storage/${gallery.image}`"
                                :alt="gallery.title || 'Gallery image'"
                                class="max-h-96 w-full rounded object-contain"
                                @error="handleImageError"
                            />
                        </div>
                        <div v-else class="flex h-64 items-center justify-center rounded bg-gray-100 text-gray-400">
                            No image available
                        </div>
                    </div>
                    
                    <div class="space-y-2 text-sm text-gray-600">
                        <div>
                            <span class="font-medium">Status:</span>
                            <span 
                                class="ml-2 inline-flex items-center rounded-full px-3 py-0.5 text-xs font-medium"
                                :class="{
                                    'bg-green-100 text-green-800': gallery.status === 'published',
                                    'bg-yellow-100 text-yellow-800': gallery.status === 'draft',
                                    'bg-red-100 text-red-800': gallery.status === 'archived'
                                }"
                            >
                                {{ gallery.status }}
                            </span>
                        </div>
                        <div>
                            <span class="font-medium">Album:</span>
                            <span v-if="gallery.album" class="ml-2">
                                {{ gallery.album.title }}
                            </span>
                            <span v-else class="ml-2 text-gray-500">No album</span>
                        </div>
                    </div>
                </div>

                <!-- Details Section -->
                <div class="space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">{{ gallery.title }}</h2>
                        <p v-if="gallery.slug" class="mt-1 text-sm text-gray-500">
                            {{ gallery.slug }}
                        </p>
                    </div>

                    <div v-if="gallery.description" class="prose max-w-none">
                        <h3 class="text-sm font-medium text-gray-900">Description</h3>
                        <p class="mt-1 text-sm text-gray-700">{{ gallery.description }}</p>
                    </div>

                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-500">Published At:</span>
                            <span>{{ formatDate(gallery.published_at) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-500">Created:</span>
                            <span>{{ formatDate(gallery.created_at) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-500">Last Updated:</span>
                            <span>{{ formatDate(gallery.updated_at) }}</span>
                        </div>
                    </div>

                    <div class="pt-4">
                        <Link 
                            :href="`/admin/gallery/${gallery.id}/edit`" 
                            class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Gallery Item
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Data -->
        <div v-else class="mx-auto mt-8 max-w-xl rounded bg-gray-50 p-8 text-center text-gray-600 shadow">
            No gallery item found.
        </div>
    </AppLayout>
</template>

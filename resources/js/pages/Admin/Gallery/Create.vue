<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
<<<<<<< HEAD
=======
import { 
    ArrowLeft, 
    Save, 
    Image, 
    Type, 
    FileText, 
    Calendar, 
    Eye, 
    EyeOff,
    Tag,
    Folder,
    UploadCloud,
    X
} from 'lucide-vue-next';
import { ref, computed } from 'vue';

import MultiImageUpload from '@/components/MultiImageUpload.vue';

interface Album {
    id: number;
    title: string;
    slug: string;
}

const props = defineProps<{
    albums: Album[];
}>();
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7

const form = useForm({
    title: '',
    slug: '',
    image: '',
    images: [],
    thumbnails: {},
    category: '',
    tags: [],
    published_at: '',
    status: 'draft',
    album_id: null,
});
<<<<<<< HEAD
=======

const showPreview = ref(false);
const previewMode = ref('edit');

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Gallery Management', href: '/admin/gallery' },
    { title: 'Add Image', href: '#' },
];

// Auto-generate slug from title
const autoSlug = computed(() => {
    return form.title
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
});

const updateSlug = () => {
    if (!form.slug || form.slug === autoSlug.value) {
        form.slug = autoSlug.value;
    }
};

const imageData = ref({
  mainImage: '',
  additionalImages: []
});

const previewContent = computed(() => {
    return {
        title: form.title || 'Image Title',
        status: form.status,
        published_at: form.published_at ? new Date(form.published_at).toLocaleDateString() : 'Not published yet',
        image: imageData.value.mainImage || null,
        images: imageData.value.additionalImages.filter(img => img),
        category: form.category || 'Uncategorized',
        tags: form.tags || []
    };
});

const handleImageUpdate = (newImages: any) => {
  imageData.value = newImages;
  form.image = newImages.mainImage;
  form.images = newImages.additionalImages.filter((img: string) => img);
};

// Drag and Drop reactive variables
const isDragging = ref(false);
const hasError = ref(false);
const uploadedImages = ref<Array<{file: File, preview: string, name: string, size: number}>>([]);

// Drag and Drop Handlers
const handleDragEnter = (e: DragEvent) => {
  e.preventDefault();
  isDragging.value = true;
  hasError.value = false;
};

const handleDragOver = (e: DragEvent) => {
  e.preventDefault();
  isDragging.value = true;
};

const handleDragLeave = (e: DragEvent) => {
  if (e.currentTarget === e.target) {
    isDragging.value = false;
  }
};

const handleDrop = (e: DragEvent) => {
  e.preventDefault();
  isDragging.value = false;
  const files = e.dataTransfer?.files;
  if (files) {
    processFiles(Array.from(files));
  }
};

const handleFileSelect = (e: Event) => {
  const target = e.target as HTMLInputElement;
  const files = target.files;
  if (files) {
    processFiles(Array.from(files));
  }
};

const processFiles = (files: File[]) => {
  hasError.value = false;

  const validFiles = files.filter(file => {
    if (!file.type.startsWith('image/')) {
      return false;
    }
    if (file.size > 10 * 1024 * 1024) {
      return false;
    }
    return true;
  });

  validFiles.forEach(file => {
    const reader = new FileReader();
    reader.onload = (e) => {
      uploadedImages.value.push({
        file,
        preview: e.target?.result as string,
        name: file.name,
        size: file.size
      });
    };
    reader.readAsDataURL(file);
  });
};

const removeImage = (index: number) => {
  uploadedImages.value.splice(index, 1);
};
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Add Gallery Image</h1>
                <Link href="/admin/gallery" class="text-blue-600 hover:underline">Back to Gallery</Link>
            </div>
        </template>
<<<<<<< HEAD
        <form @submit.prevent="form.post('/admin/gallery')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
=======

        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Form Section -->
            <div class="space-y-6">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Image Details</h2>
                    
                    <div class="space-y-4">
                        <!-- Title -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Type class="inline h-4 w-4 mr-1" />
                                Image Title *
                            </label>
                            <input 
                                v-model="form.title" 
                                type="text" 
                                @input="updateSlug"
                                placeholder="Enter image title..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400" 
                                required 
                            />
                            <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                        </div>

                        <!-- Slug -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <FileText class="inline h-4 w-4 mr-1" />
                                URL Slug
                            </label>
                            <input 
                                v-model="form.slug" 
                                type="text" 
                                placeholder="image-url-slug"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400" 
                            />
                            <div v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to auto-generate from title</p>
                        </div>

                        <!-- Enhanced Image Upload with Drag & Drop -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Image class="inline h-4 w-4 mr-1" />
                                Image Upload *
                            </label>
                            
                            <!-- Drag & Drop Zone -->
                            <div 
                                class="border-2 border-dashed rounded-lg p-8 text-center transition-all duration-200"
                                :class="{ 'border-blue-500 bg-blue-50 dark:border-blue-400 dark:bg-blue-900/20 scale-105': isDragging, 'border-red-500 bg-red-50 dark:border-red-400 dark:bg-red-900/20': hasError }"
                                @dragenter.prevent="handleDragEnter"
                                @dragover.prevent="handleDragOver"
                                @dragleave.prevent="handleDragLeave"
                                @drop.prevent="handleDrop"
                            >
                                <div class="space-y-4">
                                    <UploadCloud class="mx-auto h-12 w-12 text-gray-400" :class="{ 'text-blue-500': isDragging }" />
                                    <div class="text-sm text-gray-600 dark:text-gray-400">
                                        <label class="relative cursor-pointer rounded-md font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                            <span>Upload files</span>
                                            <input
                                                type="file"
                                                multiple
                                                accept="image/*"
                                                @change="handleFileSelect"
                                                class="sr-only"
                                            />
                                        </label>
                                        <span class="pl-1">or drag and drop</span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF, WebP up to 10MB each</p>
                                </div>
                            </div>

                            <!-- Image Preview Grid -->
                            <div v-if="uploadedImages.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4">
                                <div
                                    v-for="(image, index) in uploadedImages"
                                    :key="index"
                                    class="relative group aspect-square rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800"
                                >
                                    <img
                                        :src="image.preview"
                                        :alt="image.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <button
                                            type="button"
                                            class="text-white hover:text-red-400 transition-colors"
                                            @click="removeImage(index)"
                                        >
                                            <X class="h-5 w-5" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div v-if="form.errors.image" class="mt-1 text-sm text-red-600">{{ form.errors.image }}</div>
                        </div>

                        <!-- Published Date -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Calendar class="inline h-4 w-4 mr-1" />
                                Publish Date
                            </label>
                            <input 
                                v-model="form.published_at" 
                                type="datetime-local" 
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white" 
                            />
                            <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                        </div>

                        <!-- Album Selection -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Folder class="inline h-4 w-4 mr-1" />
                                Album
                            </label>
                            <select 
                                v-model="form.album_id" 
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="">No Album</option>
                                <option v-for="album in albums" :key="album.id" :value="album.id">
                                    {{ album.title }}
                                </option>
                            </select>
                            <div v-if="form.errors.album_id" class="mt-1 text-sm text-red-600">{{ form.errors.album_id }}</div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select 
                                v-model="form.status" 
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                            <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        @click="form.post('/admin/gallery')"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Save class="h-4 w-4" />
                        {{ form.processing ? 'Creating...' : 'Create Image' }}
                    </button>
                </div>
            </div>

            <!-- Preview Section -->
            <div v-if="showPreview" class="space-y-6">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Preview</h2>
                        <div class="flex items-center gap-2">
                            <button
                                @click="previewMode = 'edit'"
                                :class="[ 'rounded px-3 py-1 text-xs font-medium transition-colors', previewMode === 'edit' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700']"
                            >
                                Edit Mode
                            </button>
                            <button
                                @click="previewMode = 'view'"
                                :class="[ 'rounded px-3 py-1 text-xs font-medium transition-colors', previewMode === 'view' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700']"
                            >
                                View Mode
                            </button>
                        </div>
                    </div>

                    <!-- Preview Content -->
                    <div class="space-y-4">
                        <!-- Status Badge -->
                        <div class="flex items-center justify-between">
                            <span
                                :class="[ 'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                    previewContent.status === 'published' 
                                    ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700'
                                    : previewContent.status === 'draft'
                                    ? 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700'
                                    : 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700'
                                ]"
                            >
                                {{ previewContent.status.charAt(0).toUpperCase() + previewContent.status.slice(1) }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ previewContent.published_at }}</span>
                        </div>

                        <!-- Image Preview -->
                        <div v-if="previewContent.image" class="aspect-square overflow-hidden rounded-lg">
                            <img 
                                :src="previewContent.image" 
                                :alt="previewContent.title"
                                class="h-full w-full object-cover"
                            />
                        </div>
                        <div v-else class="aspect-square rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center">
                            <Image class="h-12 w-12 text-gray-400" />
                        </div>

                        <!-- Image Title -->
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ previewContent.title }}</h1>


                    </div>
                </div>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
            </div>
            <div>
                <label class="mb-1 block font-semibold">Description</label>
                <textarea v-model="form.description" class="w-full rounded border px-3 py-2" rows="3"></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Image URL</label>
                <input v-model="form.image" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.image" class="text-sm text-red-600">{{ form.errors.image }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Published At</label>
                <input v-model="form.published_at" type="datetime-local" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Create
                </button>
            </div>
        </form>
    </AppLayout>
</template>

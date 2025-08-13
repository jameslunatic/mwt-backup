<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
<<<<<<< HEAD
import { Link, useForm, usePage } from '@inertiajs/vue3';
const item = usePage().props.item as any;
const form = useForm({
    title: item.title,
    slug: item.slug,
    description: item.description,
    image: item.image,
    published_at: item.published_at,
    status: item.status,
});
=======
import { Link, useForm } from '@inertiajs/vue3';
import { 
    ArrowLeft, 
    Save, 
    Image, 
    Type, 
    FileText, 
    Calendar, 
    Eye, 
    EyeOff,
    RotateCcw
} from 'lucide-vue-next';
import { ref, computed, watch } from 'vue';

const props = defineProps<{
    gallery: any;
    albums: Array<{id: number, title: string, slug: string}>;
}>();

const form = useForm({
    title: props.gallery.title || '',
    slug: props.gallery.slug || '',
    description: props.gallery.description || '',
    image: props.gallery.image || '',  // URL string for existing image
    published_at: props.gallery.published_at || '',
    status: props.gallery.status || 'draft',
    album_id: props.gallery.album_id || null,
    file: null as File | null,
});

const file = ref<File | null>(null);
const filePreview = ref<string | null>(null);

watch(file, (newFile) => {
  if (newFile) {
    const reader = new FileReader();
    reader.onload = e => {
      filePreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(newFile);
  } else {
    filePreview.value = null;
  }
});

const showPreview = ref(false);
const previewMode = ref('edit');

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Gallery Management', href: '/admin/gallery' },
    { title: 'Edit Image', href: '#' },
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

const resetForm = () => {
    form.title = props.gallery.title || '';
    form.slug = props.gallery.slug || '';
    form.description = props.gallery.description || '';
    form.image = props.gallery.image || '';
    form.published_at = props.gallery.published_at || '';
    form.status = props.gallery.status || 'draft';
    file.value = null;
};

const previewContent = computed(() => {
    return {
        title: form.title || 'Image Title',
        description: form.description || 'Image description will appear here...',
        status: form.status,
        published_at: form.published_at ? new Date(form.published_at).toLocaleDateString() : 'Not published yet',
        image: filePreview.value || form.image || null
    };
});

async function submit() {
    if (file.value) {
        form.file = file.value;
    } else {
        form.file = null;
    }
    await form.patch(`/admin/gallery/${props.gallery.id}`, { forceFormData: true });
}

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    if (files && files.length > 0) {
        const selectedFile = files[0];
        file.value = selectedFile;
        form.file = selectedFile;
    }
};
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Gallery Image</h1>
                <Link href="/admin/gallery" class="text-blue-600 hover:underline">Back to Gallery</Link>
            </div>
        </template>
<<<<<<< HEAD
        <form @submit.prevent="form.patch(`/admin/gallery/${item.id}`)" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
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

                        <!-- Description -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <FileText class="inline h-4 w-4 mr-1" />
                                Description
                            </label>
                            <textarea 
                                v-model="form.description" 
                                rows="3"
                                placeholder="Describe the image..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                            ></textarea>
                            <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                        </div>

                        <!-- Image URL -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Image class="inline h-4 w-4 mr-1" />
                                Current Image URL *
                            </label>
                            <input 
                                v-model="form.image" 
                                type="url" 
                                placeholder="https://example.com/image.jpg"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400" 
                                required
                            />
                            <div v-if="form.errors.image" class="mt-1 text-sm text-red-600">{{ form.errors.image }}</div>
                        </div>

                        <!-- Upload New Image -->
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Image class="inline h-4 w-4 mr-1" />
                                Upload New Image
                            </label>
                            <input 
                                type="file" 
                                accept="image/*" 
                                @change="handleFileChange"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                            <div v-if="form.errors.file" class="mt-1 text-sm text-red-600">{{ form.errors.file }}</div>

                            <!-- Preview New Image -->
                            <div v-if="filePreview" class="mt-2 aspect-square overflow-hidden rounded-lg">
                                <img :src="filePreview" alt="New image preview" class="h-full w-full object-cover" />
                            </div>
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
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Album</label>
                            <select
                                v-model="form.album_id"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option :value="null">None</option>
                                <option
                                    v-for="album in albums"
                                    :key="album.id"
                                    :value="album.id"
                                >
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
                <div class="flex justify-end gap-3">
                    <Link
                        href="/admin/gallery"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-3 text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        @click.prevent="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Save class="h-4 w-4" />
                        {{ form.processing ? 'Updating...' : 'Update Image' }}
                    </button>
                </div>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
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
                    Update
                </button>
            </div>
        </form>
    </AppLayout>
</template>

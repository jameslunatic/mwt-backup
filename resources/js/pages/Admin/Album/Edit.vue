<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <template #header>
      <div class="flex items-center justify-between py-4">
        <div class="flex items-center gap-4">
          <Link :href="route('admin.albums.index')" class="flex items-center text-gray-500 hover:text-gray-700">
            <ArrowLeft class="mr-2 h-5 w-5" />
            Back to Albums
          </Link>
        </div>
        <button
          type="button"
          @click="confirmDelete"
          class="inline-flex items-center rounded-md border border-transparent bg-red-100 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
        >
          <Trash2 class="mr-2 h-4 w-4" />
          Delete Album
        </button>
      </div>
    </template>

    <div class="grid gap-6 lg:grid-cols-2">
      <!-- Form Section -->
      <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Album Details</h2>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium"
                  :class="{
                    'bg-yellow-100 text-yellow-800': album.status === 'draft',
                    'bg-green-100 text-green-800': album.status === 'published',
                    'bg-red-100 text-red-800': album.status === 'archived',
                  }">
              {{ album.status }}
            </span>
          </div>
          
          <form @submit.prevent="update" enctype="multipart/form-data">
            <div class="space-y-4 mt-4">
              <!-- Title -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  Title *
                </label>
                <TextInput 
                  v-model="form.title" 
                  :error="form.errors.title"
                  class="w-full"
                  placeholder="Enter album title"
                />
              </div>

              <!-- Description -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  Description
                </label>
                <TextareaInput 
                  v-model="form.description" 
                  :error="form.errors.description"
                  class="w-full"
                  rows="4"
                  placeholder="Enter album description"
                />
              </div>

              <!-- Slug -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  URL Slug *
                  <span class="ml-1 text-xs text-gray-500">(auto-generated but can be edited)</span>
                </label>
                <TextInput 
                  v-model="form.slug" 
                  :error="form.errors.slug"
                  class="w-full"
                  placeholder="album-title"
                  @blur="formatSlug"
                />
              </div>

              <!-- Status -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  Status *
                </label>
                <select 
                  v-model="form.status"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                  :class="{ 'border-red-500': form.errors.status }"
                >
                  <option value="draft">Draft</option>
                  <option value="published">Published</option>
                  <option value="archived">Archived</option>
                </select>
                <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
              </div>

              <!-- Cover Image -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  Cover Image
                </label>
                <input 
                  type="file" 
                  accept="image/*"
                  @change="handleCoverImageChange"
                  class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"
                />
                <p class="mt-1 text-xs text-gray-500">Leave empty to keep current cover image. Recommended size: 1200x630px</p>
              </div>

              <!-- Additional Images -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  Add More Images
                </label>
                <input 
                  type="file" 
                  multiple
                  accept="image/*"
                  @change="handleImagesChange"
                  class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"
                />
                <p class="mt-1 text-xs text-gray-500">Select multiple images to add to this album</p>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-6 flex justify-end">
              <button 
                type="submit" 
                class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                :disabled="form.processing"
              >
                <Save v-if="!form.processing" class="mr-2 h-4 w-4" />
                {{ form.processing ? 'Updating...' : 'Update Album' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Preview Section -->
      <div class="space-y-6">
        <!-- Cover Image Preview -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h2 class="mb-4 text-lg font-semibold text-gray-900">Cover Image</h2>
          <div class="relative aspect-[16/9] w-full overflow-hidden rounded-lg bg-gray-100">
            <img 
              v-if="coverImagePreview || album.cover_image" 
              :src="coverImagePreview || '/storage/' + album.cover_image" 
              alt="Cover Preview" 
              class="h-full w-full object-cover"
            />
            <div v-else class="flex h-full w-full items-center justify-center bg-gray-50">
              <Image class="h-12 w-12 text-gray-400" />
            </div>
          </div>
        </div>

        <!-- Images Grid -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Album Images</h2>
            <span class="text-sm text-gray-500">{{ album.images_count }} images</span>
          </div>
          
          <div v-if="album.images && album.images.length > 0" class="grid grid-cols-3 gap-4">
            <div v-for="(image, index) in album.images" :key="image.id" class="group relative">
              <img :src="'/storage/' + image.image_path" :alt="`Image ${index + 1}`" class="h-32 w-full rounded border object-cover" />
              <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 opacity-0 transition-opacity group-hover:opacity-100">
                <button 
                  type="button"
                  @click="deleteImage(image)"
                  class="rounded-full bg-red-500 p-2 text-white hover:bg-red-600"
                  title="Delete Image"
                >
                  <Trash2 class="h-4 w-4" />
                </button>
              </div>
              <span v-if="album.cover_image && album.cover_image === image.image_path" class="absolute top-1 left-1 rounded bg-blue-500 px-2 py-0.5 text-xs font-medium text-white">Cover</span>
              <span v-else class="absolute top-1 left-1 rounded bg-gray-500 px-2 py-0.5 text-xs font-medium text-white cursor-pointer" @click="setAsCover(image)">Set as Cover</span>
            </div>
          </div>
          <div v-else class="flex h-32 items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50">
            <p class="text-sm text-gray-500">No images in this album</p>
          </div>
          
          <!-- New Images Preview -->
          <div v-if="imagePreviews.length > 0" class="mt-6">
            <h3 class="mb-2 text-sm font-medium text-gray-700">New Images to Add</h3>
            <div class="grid grid-cols-3 gap-4">
              <div v-for="(preview, index) in imagePreviews" :key="'new-'+index" class="relative">
                <img :src="preview" :alt="`New Image ${index + 1}`" class="h-32 w-full rounded border object-cover" />
                <button 
                  type="button"
                  @click="removeImagePreview(index)"
                  class="absolute -right-2 -top-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                  title="Remove Image"
                >
                  <X class="h-3 w-3" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <ConfirmationModal :show="showDeleteModal" @close="showDeleteModal = false">
      <template #title>
        Delete Album
      </template>
      <template #content>
        <p class="text-gray-600">Are you sure you want to delete this album? This action cannot be undone.</p>
        <p class="mt-2 text-sm text-gray-500">All images in this album will also be permanently deleted.</p>
      </template>
      <template #footer>
        <SecondaryButton @click="showDeleteModal = false">
          Cancel
        </SecondaryButton>
        <DangerButton 
          class="ml-3" 
          :class="{ 'opacity-25': deleteForm.processing }" 
          :disabled="deleteForm.processing"
          @click="deleteAlbum"
        >
          <Trash2 class="mr-2 h-4 w-4" />
          Delete Album
        </DangerButton>
      </template>
    </ConfirmationModal>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ArrowLeft, Save, Image as ImageIcon, Trash2, X } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import TextInput from '@/components/TextInput.vue';
import TextareaInput from '@/components/TextareaInput.vue';
import ConfirmationModal from '@/components/ConfirmationModal.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import DangerButton from '@/components/DangerButton.vue';

const props = defineProps({
  album: {
    type: Object,
    required: true,
  },
});

const breadcrumbs = [
  { title: 'Dashboard', href: '/admin' },
  { title: 'Albums', href: '/admin/albums' },
  { title: 'Edit Album', href: '#' },
];

const form = useForm({
  title: props.album.title,
  slug: props.album.slug,
  description: props.album.description || '',
  status: props.album.status,
  cover_image: null,
  images: [],
  _method: 'PUT',
});

const deleteForm = useForm({});
const showDeleteModal = ref(false);
const imagePreviews = ref([]);
const coverImagePreview = ref(null);

// Format title to URL-friendly slug
const formatSlug = () => {
  if (!form.slug) {
    form.slug = form.title
      .toLowerCase()
      .replace(/[^\w\s-]/g, '') // Remove special chars
      .replace(/\s+/g, '-')     // Replace spaces with -
      .replace(/-+/g, '-')      // Replace multiple - with single -
      .trim();
  }
};

// Watch for title changes to auto-update slug if empty
watch(() => form.title, (newTitle) => {
  if (!form.slug && newTitle) {
    formatSlug();
  }
});

const handleCoverImageChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    form.cover_image = file;
    const reader = new FileReader();
    reader.onload = (e) => {
      coverImagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

const handleImagesChange = (event) => {
  const files = event.target.files;
  if (files && files.length > 0) {
    // Convert FileList to array and add to form.images
    const newImages = Array.from(files);
    form.images = [...form.images, ...newImages];
    
    // Generate previews for new images
    newImages.forEach(file => {
      const reader = new FileReader();
      reader.onload = (e) => {
        imagePreviews.value.push(e.target.result);
      };
      reader.readAsDataURL(file);
    });
  }
};

const removeImagePreview = (index) => {
  // Remove the preview and the corresponding file from form.images
  imagePreviews.value.splice(index, 1);
  form.images.splice(index, 1);
};

const update = () => {
  form.post(route('admin.albums.update', props.album.id), {
    preserveScroll: true,
    onSuccess: () => {
      // Reset file inputs after successful update
      const fileInputs = document.querySelectorAll('input[type="file"]');
      fileInputs.forEach(input => {
        input.value = '';
      });
      
      // Clear previews and reset form.images
      imagePreviews.value = [];
      form.images = [];
      coverImagePreview.value = null;
      form.cover_image = null;
    },
  });
};

const confirmDelete = () => {
  showDeleteModal.value = true;
};

const deleteAlbum = () => {
  deleteForm.delete(route('admin.albums.destroy', props.album.id), {
    preserveScroll: true,
    onSuccess: () => {
      showDeleteModal.value = false;
      router.visit(route('admin.albums.index'));
    },
  });
};

const deleteImage = (image) => {
  if (confirm('Are you sure you want to delete this image? This action cannot be undone.')) {
    router.delete(route('admin.albums.images.destroy', [props.album.id, image.id]), {
      preserveScroll: true,
    });
  }
};

const setAsCover = (image) => {
  router.put(route('admin.albums.set-cover', [props.album.id, image.id]), {}, {
    preserveScroll: true,
  });
};
</script>

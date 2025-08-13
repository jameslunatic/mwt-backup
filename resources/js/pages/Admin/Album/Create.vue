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
      </div>
    </template>

    <div class="grid gap-6 lg:grid-cols-2">
      <!-- Form Section -->
      <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h2 class="mb-4 text-lg font-semibold text-gray-900">Album Details</h2>
          
          <form @submit.prevent="store" enctype="multipart/form-data">
            <div class="space-y-4">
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
                  <option value="">Select a status</option>
                  <option value="draft">Draft</option>
                  <option value="published">Published</option>
                  <option value="archived">Archived</option>
                </select>
                <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
              </div>

              <!-- Images -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                  Images *
                </label>
                <input 
                  type="file" 
                  multiple
                  accept="image/*"
                  @change="handleImagesChange"
                  class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"
                />
                <p v-if="form.errors.images" class="mt-1 text-sm text-red-600">{{ form.errors.images }}</p>
                <p class="mt-1 text-xs text-gray-500">The first image will be used as the cover. Recommended size: 1200x630px</p>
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
                {{ form.processing ? 'Creating...' : 'Create Album' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Preview Section -->
      <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
          <h2 class="mb-4 text-lg font-semibold text-gray-900">Preview</h2>
          
          <div class="space-y-4">
            <!-- Images Preview -->
            <div v-if="imagePreviews.length > 0" class="grid grid-cols-2 gap-2">
              <div v-for="(preview, index) in imagePreviews" :key="index" class="relative">
                <img :src="preview" :alt="`Image ${index + 1}`" class="h-32 w-full rounded border object-cover" />
                <span v-if="index === 0" class="absolute top-1 left-1 rounded bg-blue-500 px-2 py-0.5 text-xs font-medium text-white">Cover</span>
              </div>
            </div>
            <div v-else class="flex h-48 items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50">
              <div class="text-center">
                <Image class="mx-auto h-12 w-12 text-gray-400" />
                <p class="mt-2 text-sm text-gray-500">No images selected</p>
              </div>
            </div>

            <!-- Album Info -->
            <div class="space-y-2">
              <h3 class="text-lg font-medium text-gray-900">{{ form.title || 'Album Title' }}</h3>
              <p class="text-sm text-gray-600">
                {{ form.description || 'Album description will appear here...' }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { ArrowLeft, Save, Image } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import TextInput from '@/components/TextInput.vue';
import TextareaInput from '@/components/TextareaInput.vue';

const breadcrumbs = [
  { title: 'Dashboard', href: '/admin' },
  { title: 'Albums', href: '/admin/albums' },
  { title: 'Create Album', href: '#' },
];

const form = useForm({
  title: '',
  slug: '',
  description: '',
  status: 'draft',
  images: [],
});

const imagePreviews = ref([]);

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

const handleImagesChange = (event) => {
  const files = event.target.files;
  form.images = files;
  
  // Generate previews
  imagePreviews.value = [];
  if (files && files.length > 0) {
    Array.from(files).forEach(file => {
      const reader = new FileReader();
      reader.onload = (e) => {
        imagePreviews.value.push(e.target.result);
      };
      reader.readAsDataURL(file);
    });
  }
};

const store = () => {
  console.log('Form submission started');
  
  const formData = new FormData();
  formData.append('title', form.title);
  formData.append('description', form.description);
  
  // Log form data before appending files
  console.log('Form data before files:', {
    title: form.title,
    description: form.description,
    hasImages: form.images && form.images.length > 0
  });
  
  if (form.images && form.images.length > 0) {
    console.log('Processing', form.images.length, 'images');
    
    Array.from(form.images).forEach((file, index) => {
      console.log(`Appending image ${index}:`, file.name, file.type, file.size);
      formData.append('images[]', file);
      
      if (index === 0) {
        console.log('Setting first image as cover:', file.name);
        formData.append('cover_image', file);
      }
    });
  } else {
    console.log('No images selected');
  }
  
  // Log all form data keys for debugging
  for (let pair of formData.entries()) {
    console.log(pair[0] + ': ', pair[1]);
  }
  
  form.post(route('admin.albums.store'), formData, {
    forceFormData: true,
    onSuccess: () => {
      console.log('Album created successfully');
      // Redirect to albums index page
      window.location.href = route('admin.albums.index');
    },
    onError: (errors) => {
      console.error('Error creating album:', errors);
      // Show error message to user
      alert('Failed to create album. Please check the form for errors.');
    },
    onFinish: () => {
      console.log('Form submission finished');
    }
  });
};
</script>

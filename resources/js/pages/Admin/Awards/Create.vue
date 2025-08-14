<template>
    <AppLayout :breadcrumbs="breadcrumbs">
      <template #header>
        <div class="flex items-center justify-between py-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Create Award</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Add a new award or recognition</p>
          </div>
          <Link
            :href="route('admin.awards.index')"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Return to Awards
          </Link>
        </div>
      </template>

      <div class="max-w-2xl mx-auto">
        <form @submit.prevent="submit" class="space-y-6">
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
              :class="{ 'border-red-500 dark:border-red-500': form.errors.title }"
            />
            <InputError :message="form.errors.title" class="mt-2" />
          </div>

          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
            <textarea
              id="description"
              v-model="form.description"
              rows="4"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
              :class="{ 'border-red-500 dark:border-red-500': form.errors.description }"
            ></textarea>
            <InputError :message="form.errors.description" class="mt-2" />
          </div>

          <div>
            <label for="recipient" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Recipient</label>
            <input
              id="recipient"
              v-model="form.recipient"
              type="text"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
              :class="{ 'border-red-500 dark:border-red-500': form.errors.recipient }"
            />
            <InputError :message="form.errors.recipient" class="mt-2" />
          </div>

          <div>
            <label for="date_awarded" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date Awarded</label>
            <input
              id="date_awarded"
              v-model="form.date_awarded"
              type="date"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
              :class="{ 'border-red-500 dark:border-red-500': form.errors.date_awarded }"
            />
            <InputError :message="form.errors.date_awarded" class="mt-2" />
          </div>

          <div>
            <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
            <select
              id="category"
              v-model="form.category"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
              :class="{ 'border-red-500 dark:border-red-500': form.errors.category }"
            >
              <option value="">Select a category</option>
              <option value="individual">Individual</option>
              <option value="organization">Organization</option>
              <option value="department">Department</option>
            </select>
            <InputError :message="form.errors.category" class="mt-2" />
          </div>

          <div>
            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image</label>
            <input
              id="image"
              type="file"
              @change="handleImageUpload"
              accept="image/*"
              class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-300 dark:hover:file:bg-gray-600"
            />
            <InputError :message="form.errors.image" class="mt-2" />
          </div>

          <div v-if="imagePreview" class="mt-4">
            <img :src="imagePreview" alt="Preview" class="h-32 w-32 object-cover rounded-lg dark:border-gray-600" />
          </div>

          <div class="flex justify-end space-x-3">
            <Link
              :href="route('admin.awards.index')"
              class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus:ring-indigo-400"
            >
              {{ form.processing ? 'Creating...' : 'Create Award' }}
            </button>
          </div>
        </form>
      </div>
    </AppLayout>
</template>

<script setup lang="ts">
  import { ref } from 'vue'
  import { useForm, Link } from '@inertiajs/vue3'
  import AppLayout from '@/layouts/AppLayout.vue'
  import InputError from '@/components/InputError.vue'

  const imagePreview = ref<string | null>(null)

  const breadcrumbs = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Awards', href: route('admin.awards.index') },
    { title: 'Create Award', href: route('admin.awards.create') },
  ]

  const form = useForm({
    title: '',
    description: '',
    recipient: '',
    date_awarded: '',
    category: '',
    image: null as File | null,
  })

  const handleImageUpload = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0]
    if (file) {
      form.image = file
      const reader = new FileReader()
      reader.onload = (e) => {
        imagePreview.value = e.target?.result as string
      }
      reader.readAsDataURL(file)
    }
  }

  const submit = () => {
    form.post(route('admin.awards.store'), {
      forceFormData: true,
      onSuccess: () => {
        form.reset()
        imagePreview.value = null
      },
    })
  }
</script>

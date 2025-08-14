<template>
    <AppLayout>
      <template #header>
        <div class="flex items-center justify-between py-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Award Details</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">View award information</p>
          </div>
        </div>
      </template>

      <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg dark:bg-gray-800 dark:border-gray-700">
          <div class="px-4 py-5 sm:px-6">
            <div class="flex justify-between items-start">
              <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                  {{ award.title }}
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                  Award details and information
                </p>
              </div>
              <div class="flex space-x-2">
                <Link
                  :href="route('admin.awards.edit', award.id)"
                  class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
                >
                  Edit
                </Link>
                <Link
                  :href="route('admin.awards.index')"
                  class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
                >
                  Back to List
                </Link>
              </div>
            </div>
          </div>
          <div class="border-t border-gray-200 dark:border-gray-700">
            <dl>
              <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-700">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Title</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">{{ award.title }}</dd>
              </div>
              <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-800">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">{{ award.description }}</dd>
              </div>
              <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-700">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Recipient</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">{{ award.recipient }}</dd>
              </div>
              <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-800">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date Awarded</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">{{ formatDate(award.date_awarded) }}</dd>
              </div>
              <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-700">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Category</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                  <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                    :class="{
                      'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': award.category === 'individual',
                      'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300': award.category === 'organization',
                      'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300': award.category === 'department',
                    }"
                  >
                    {{ award.category }}
                  </span>
                </dd>
              </div>
              <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-800">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Image</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                  <div v-if="award.image_url" class="flex-shrink-0">
                    <img
                      :src="award.image_url"
                      :alt="award.title"
                      class="h-32 w-32 rounded-lg object-cover dark:border-gray-600"
                    />
                  </div>
                  <div v-else class="text-gray-500 dark:text-gray-400">No image uploaded</div>
                </dd>
              </div>
              <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-700">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">{{ formatRelativeDate(award.created_at) }}</dd>
              </div>
              <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 dark:bg-gray-800">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">{{ formatRelativeDate(award.updated_at) }}</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </AppLayout>
</template>

<script setup lang="ts">
  import { Link } from '@inertiajs/vue3'
  import AppLayout from '@/layouts/AppLayout.vue'

  const props = defineProps<{
    award: {
      id: number
      title: string
      description: string
      recipient: string
      date_awarded: string
      category: string
      image_url?: string
      created_at: string
      updated_at: string
    }
  }>()

  const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
    })
  }

  const formatRelativeDate = (date: string) => {
    const now = new Date()
    const past = new Date(date)
    const diffInDays = Math.floor((now.getTime() - past.getTime()) / (1000 * 60 * 60 * 24))

    if (diffInDays === 0) return 'today'
    if (diffInDays === 1) return 'yesterday'
    if (diffInDays < 7) return `${diffInDays} days ago`
    if (diffInDays < 30) return `${Math.floor(diffInDays / 7)} weeks ago`
    return `${Math.floor(diffInDays / 30)} months ago`
  }
</script>

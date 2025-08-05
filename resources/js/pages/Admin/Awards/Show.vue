<template>
  <div>
    <AppHeader>
      <template #title>Award Details</template>
      <template #description>View award information</template>
    </AppHeader>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
      <div class="px-4 py-5 sm:px-6">
        <div class="flex justify-between items-center">
          <div>
            <h3 class="text-lg leading-6 font-medium text-gray-900">
              {{ award.title }}
            </h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
              Award details and information
            </p>
          </div>
          <div class="flex space-x-2">
            <Link
              :href="route('admin.awards.edit', award.id)"
              class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 bg-white hover:bg-gray-50"
            >
              <Icon name="edit" class="h-4 w-4 mr-1" />
              Edit
            </Link>
            <Link
              :href="route('admin.awards.index')"
              class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 bg-white hover:bg-gray-50"
            >
              Back to List
            </Link>
          </div>
        </div>
      </div>

      <div class="border-t border-gray-200">
        <dl>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Title</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              {{ award.title }}
            </dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Description</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              {{ award.description }}
            </dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Recipient</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              {{ award.recipient }}
            </dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Date Awarded</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              {{ formatDate(award.date_awarded) }}
            </dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Category</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              <span
                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                :class="{
                  'bg-green-100 text-green-800': award.category === 'individual',
                  'bg-blue-100 text-blue-800': award.category === 'organization',
                  'bg-purple-100 text-purple-800': award.category === 'department',
                }"
              >
                {{ award.category }}
              </span>
            </dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Image</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              <div v-if="award.image_url" class="flex items-center">
                <img
                  :src="award.image_url"
                  :alt="award.title"
                  class="h-32 w-32 rounded-lg object-cover"
                />
              </div>
              <div v-else class="text-sm text-gray-500">
                No image available
              </div>
            </dd>
          </div>
          <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Created</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              {{ formatRelativeDate(award.created_at) }}
            </dd>
          </div>
          <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
              {{ formatRelativeDate(award.updated_at) }}
            </dd>
          </div>
        </dl>
      </div>
    </div>

    <div class="mt-6 flex justify-between">
      <Link
        :href="route('admin.awards.index')"
        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
      >
        <Icon name="arrow-left" class="h-4 w-4 mr-2" />
        Back to Awards
      </Link>
      <div class="flex space-x-2">
        <button
          @click="deleteAward"
          type="button"
          class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50"
        >
          <Icon name="trash" class="h-4 w-4 mr-2" />
          Delete
        </button>
        <Link
          :href="route('admin.awards.edit', award.id)"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700"
        >
          <Icon name="edit" class="h-4 w-4 mr-2" />
          Edit Award
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3'
import AppHeader from '@/components/AppHeader.vue'
import Icon from '@/components/Icon.vue'

interface Award {
  id: number
  title: string
  description: string
  recipient: string
  date_awarded: string
  category: string
  image_url: string
  created_at: string
  updated_at: string
}

const props = defineProps<{
  award: Award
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

const deleteAward = () => {
  if (confirm(`Are you sure you want to delete "${props.award.title}"? This action cannot be undone.`)) {
    router.delete(route('admin.awards.destroy', props.award.id))
  }
}
</script>

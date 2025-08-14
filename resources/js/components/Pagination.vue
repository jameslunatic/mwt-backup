<template>
    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
      <a
        v-for="link in links"
        :key="link.label"
        :href="link.url || '#'"
        v-html="link.label"
        :class="[
          link.active ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
          'relative inline-flex items-center px-4 py-2 border text-sm font-medium'
        ]"
        :aria-current="link.active ? 'page' : undefined"
        @click.prevent="navigate(link.url)"
      ></a>
    </nav>
</template>

<script setup lang="ts">
  import { defineProps } from 'vue'
  import { router } from '@inertiajs/vue3'

  interface PaginationLink {
    url: string | null
    label: string
    active: boolean
  }

  const props = defineProps<{
    links: PaginationLink[]
  }>()

  const navigate = (url: string | null) => {
    if (url) {
      router.visit(url)
    }
  }
</script>

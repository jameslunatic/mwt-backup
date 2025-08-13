<script setup lang="ts">
interface Props {
  status: 'draft' | 'published' | 'archived' | string
}
defineProps<Props>()
</script>

<template>
  <span
    :class="[
      'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border',
      status === 'published'
        ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-200 dark:border-green-700'
        : status === 'draft'
        ? 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700'
        : 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700'
    ]"
  >
    {{ status.charAt(0).toUpperCase() + status.slice(1) }}
  </span>
</template>

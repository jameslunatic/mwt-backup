<script setup lang="ts">
import { FileText } from 'lucide-vue-next'

interface Props {
  title: string
  message?: string
}
withDefaults(defineProps<Props>(), {
  message: '',
})
</script>

<template>
  <div class="text-center py-12">
    <FileText class="mx-auto h-12 w-12 text-gray-400" />
    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">{{ title }}</h3>
    <p v-if="message" class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ message }}</p>
    <div class="mt-6">
      <slot />
    </div>
  </div>
</template>

<template>
  <button
    :type="type"
    :disabled="disabled"
    :class="[
      'relative inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600',
      {
        'cursor-not-allowed opacity-50': disabled,
        'focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500': !disabled,
      },
      customClass
    ]"
    @click="$emit('click', $event)"
  >
    <slot />
  </button>
</template>

<script setup lang="ts">
interface Props {
  type?: 'button' | 'submit' | 'reset'
  disabled?: boolean
  customClass?: string
}

withDefaults(defineProps<Props>(), {
  type: 'button',
  disabled: false,
  customClass: '',
})

defineEmits<{
  click: [event: MouseEvent]
}>()
</script>

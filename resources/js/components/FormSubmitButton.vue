<template>
    <button 
        type="submit" 
        class="w-full py-3 px-6 rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        :class="buttonClasses"
        :disabled="disabled || loading"
    >
        <span class="flex items-center justify-center">
            <svg 
                v-if="loading" 
                class="animate-spin -ml-1 mr-3 h-5 w-5" 
                :class="loadingIconColor"
                xmlns="http://www.w3.org/2000/svg" 
                fill="none" 
                viewBox="0 0 24 24"
            >
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <slot v-if="!loading" />
            <span v-else>{{ loadingText }}</span>
        </span>
    </button>
</template>

<script setup lang="ts">
import { computed } from 'vue'

interface Props {
    loading?: boolean
    disabled?: boolean
    loadingText?: string
    variant?: 'primary' | 'secondary' | 'success' | 'danger'
}

const props = withDefaults(defineProps<Props>(), {
    loadingText: 'Sending...',
    variant: 'primary'
})

const buttonClasses = computed(() => {
    const baseClasses = {
        primary: 'bg-blue-600 text-white hover:bg-blue-700',
        secondary: 'bg-gray-600 text-white hover:bg-gray-700',
        success: 'bg-green-600 text-white hover:bg-green-700',
        danger: 'bg-red-600 text-white hover:bg-red-700'
    }
    return baseClasses[props.variant]
})

const loadingIconColor = computed(() => {
    return props.variant === 'primary' || props.variant === 'success' || props.variant === 'danger' 
        ? 'text-white' 
        : 'text-gray-600'
})
</script>

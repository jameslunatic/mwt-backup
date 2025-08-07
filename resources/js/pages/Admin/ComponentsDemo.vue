<template>
  <div class="p-8">
    <div class="mx-auto max-w-4xl">
      <h1 class="mb-8 text-3xl font-bold text-gray-900 dark:text-white">Button Component Demo</h1>
      
      <div class="space-y-8">
        <!-- Basic Usage -->
        <section>
          <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-gray-200">Basic Usage</h2>
          <div class="flex flex-wrap gap-4">
            <BaseButton @click="handleClick">
              Click Me
            </BaseButton>
            
            <BaseButton @click="handleClick">
              <span>With Icon</span>
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </BaseButton>
          </div>
        </section>

        <!-- Disabled State -->
        <section>
          <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-gray-200">Disabled State</h2>
          <BaseButton disabled>
            Disabled Button
          </BaseButton>
        </section>

        <!-- Form Usage -->
        <section>
          <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-gray-200">Form Usage</h2>
          <form @submit.prevent="handleSubmit" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
              <input 
                v-model="form.name" 
                type="text" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                required
              />
            </div>
            
            <BaseButton type="submit">
              Submit Form
            </BaseButton>
          </form>
        </section>

        <!-- Custom Styling -->
        <section>
          <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-gray-200">Custom Styling</h2>
          <div class="flex flex-wrap gap-4">
            <BaseButton custom-class="bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-700 dark:text-blue-100 dark:hover:bg-blue-600">
              Blue Variant
            </BaseButton>
            
            <BaseButton custom-class="bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-700 dark:text-green-100 dark:hover:bg-green-600">
              Green Variant
            </BaseButton>
          </div>
        </section>

        <!-- Click Counter -->
        <section>
          <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-gray-200">Interactive Demo</h2>
          <div class="space-y-4">
            <p class="text-gray-600 dark:text-gray-400">
              Click count: <span class="font-bold text-lg">{{ clickCount }}</span>
            </p>
            <BaseButton @click="incrementCounter">
              Increment Counter
            </BaseButton>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import BaseButton from '@/components/BaseButton.vue'

const clickCount = ref(0)
const form = ref({
  name: ''
})

const handleClick = () => {
  alert('Button clicked!')
}

const handleSubmit = () => {
  alert(`Form submitted with name: ${form.value.name}`)
  form.value.name = ''
}

const incrementCounter = () => {
  clickCount.value++
}
</script>

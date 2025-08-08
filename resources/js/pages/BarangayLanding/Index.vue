<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-blue-600 text-white py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-center">Our Barangays</h1>
        <p class="mt-4 text-xl text-center text-blue-100">
          Discover the vibrant communities that make up our municipality
        </p>
      </div>
    </div>

    <!-- Barangays Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div v-if="barangays.length === 0" class="text-center py-12">
        <p class="text-gray-500 text-lg">No barangays found.</p>
      </div>
      
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div 
          v-for="barangay in barangays" 
          :key="barangay.id"
          class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300"
        >
          <div class="p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ barangay.name }}</h3>
            <p class="text-gray-600 text-sm mb-4">{{ barangay.description || 'No description available' }}</p>
            
            <div class="space-y-2 text-sm">
              <div class="flex items-center text-gray-500">
                <span class="font-medium">Captain:</span>
                <span class="ml-2">{{ barangay.captain || 'Not specified' }}</span>
              </div>
              <div class="flex items-center text-gray-500">
                <span class="font-medium">Population:</span>
                <span class="ml-2">{{ barangay.population || 'Not specified' }}</span>
              </div>
              <div class="flex items-center text-gray-500">
                <span class="font-medium">Contact:</span>
                <span class="ml-2">{{ barangay.contact_number || barangay.email || 'Not specified' }}</span>
              </div>
            </div>

            <div class="mt-4">
              <Link 
                :href="`/barangays/${barangay.id}`"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors"
              >
                View Details
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  barangays: {
    type: Array,
    required: true
  }
})
</script>
